<?php
/**
 * BigModel (Zhipu) chat client.
 *
 * The teaching host disables exec(), curl_exec() and URL-aware file functions,
 * so this talks HTTPS itself over a socket: connect with TLS, write the request
 * head and body by hand, dechunk the reply, then decode the JSON.
 *
 * The key is read from a file outside the web root and never returned, logged
 * or echoed.
 */

declare(strict_types=1);

final class BigModel
{
    public const HOST = 'open.bigmodel.cn';
    public const PATH = '/api/paas/v4/chat/completions';
    public const MODEL = 'glm-4-flash';

    /** Where the key lives: outside public_html, 600. */
    public static function keyPath(): string
    {
        $env = getenv('AI_KEY_PATH');
        if (is_string($env) && $env !== '') {
            return $env;
        }
        if (is_dir('/data/home/s243190835/secrets')) {
            return '/data/home/s243190835/secrets/ai.key';
        }
        return dirname(__DIR__, 2) . '/secrets/ai.key';   // local development only
    }

    public static function key(): ?string
    {
        $path = self::keyPath();
        if (!is_file($path) || !is_readable($path)) {
            return null;
        }
        $key = trim((string) file_get_contents($path));
        return $key === '' ? null : $key;
    }

    public static function configured(): bool
    {
        return self::key() !== null;
    }

    /**
     * Send one chat request.
     *
     * @param array<int, array{role: string, content: string}> $messages
     * @return array{ok: bool, answer: ?string, status: int, ms: int, raw: string, error: ?string}
     */
    public static function chat(array $messages, array $opts = []): array
    {
        $started = microtime(true);
        $key = self::key();
        if ($key === null) {
            return ['ok' => false, 'answer' => null, 'status' => 0, 'ms' => 0, 'raw' => '',
                    'error' => 'The assistant is not configured on this server.'];
        }

        $payload = json_encode([
            'model' => $opts['model'] ?? self::MODEL,
            'messages' => $messages,
            'temperature' => $opts['temperature'] ?? 0.2,
            'max_tokens' => $opts['max_tokens'] ?? 320,
            'stream' => false,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $headers = [
            'Host: ' . self::HOST,
            'Authorization: Bearer ' . $key,
            'Content-Type: application/json',
            'Accept: application/json',
            'Accept-Encoding: identity',
            'Content-Length: ' . strlen($payload),
            'Connection: close',
        ];

        $res = self::httpsPost(self::HOST, self::PATH, $headers, $payload, 20);
        $ms = (int) round((microtime(true) - $started) * 1000);

        if ($res['error'] !== null) {
            return ['ok' => false, 'answer' => null, 'status' => 0, 'ms' => $ms, 'raw' => '',
                    'error' => $res['error']];
        }

        $json = json_decode($res['body'], true);
        $answer = $json['choices'][0]['message']['content'] ?? null;
        $err = null;
        if (!is_array($json)) {
            $err = 'The provider did not return JSON (HTTP ' . $res['status'] . ').';
        } elseif (isset($json['error'])) {
            $err = (string) ($json['error']['message'] ?? $json['error']['code'] ?? 'provider error');
        } elseif ($answer === null) {
            $err = 'The provider returned JSON without an answer field.';
        }

        return [
            'ok' => $err === null,
            'answer' => $err === null ? trim((string) $answer) : null,
            'status' => $res['status'],
            'ms' => $ms,
            'raw' => $res['body'],
            'error' => $err,
        ];
    }

    /**
     * Minimal HTTPS client: TLS handshake, request, read, dechunk.
     * @return array{status: int, body: string, error: ?string}
     */
    private static function httpsPost(string $host, string $path, array $headers, string $body, int $timeout): array
    {
        $ctx = stream_context_create([
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'SNI_enabled' => true],
        ]);
        $errno = 0;
        $errstr = '';
        $fp = @stream_socket_client('ssl://' . $host . ':443', $errno, $errstr, $timeout,
            STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) {
            return ['status' => 0, 'body' => '', 'error' => 'connect failed: ' . ($errstr ?: 'error ' . $errno)];
        }
        stream_set_timeout($fp, $timeout);

        $request = 'POST ' . $path . " HTTP/1.1\r\n" . implode("\r\n", $headers) . "\r\n\r\n" . $body;
        if (@fwrite($fp, $request) === false) {
            fclose($fp);
            return ['status' => 0, 'body' => '', 'error' => 'could not write the request'];
        }

        $response = '';
        while (!feof($fp)) {
            $chunk = fread($fp, 8192);
            if ($chunk === false) {
                break;
            }
            $response .= $chunk;
            $meta = stream_get_meta_data($fp);
            if (!empty($meta['timed_out'])) {
                fclose($fp);
                return ['status' => 0, 'body' => '', 'error' => 'the provider did not answer in ' . $timeout . 's'];
            }
        }
        fclose($fp);

        $split = strpos($response, "\r\n\r\n");
        if ($split === false) {
            return ['status' => 0, 'body' => '', 'error' => 'malformed response from the provider'];
        }
        $head = substr($response, 0, $split);
        $payload = substr($response, $split + 4);

        $status = 0;
        if (preg_match('#^HTTP/\d\.\d\s+(\d{3})#', $head, $m)) {
            $status = (int) $m[1];
        }
        if (stripos($head, 'transfer-encoding: chunked') !== false) {
            $payload = self::dechunk($payload);
        }
        if (preg_match('#content-encoding:\s*gzip#i', $head) && function_exists('gzdecode')) {
            $decoded = @gzdecode($payload);
            if ($decoded !== false) {
                $payload = $decoded;
            }
        }
        return ['status' => $status, 'body' => $payload, 'error' => null];
    }

    private static function dechunk(string $data): string
    {
        $out = '';
        $pos = 0;
        $len = strlen($data);
        while ($pos < $len) {
            $eol = strpos($data, "\r\n", $pos);
            if ($eol === false) {
                break;
            }
            $sizeLine = trim(substr($data, $pos, $eol - $pos));
            $size = hexdec(explode(';', $sizeLine)[0]);
            $pos = $eol + 2;
            if ($size <= 0) {
                break;
            }
            $out .= substr($data, $pos, (int) $size);
            $pos += (int) $size + 2;
        }
        return $out;
    }
}
