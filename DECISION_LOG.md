# Decision log - AI assistant, 14 December 2026

Every entry records what was asked for, what came back, what I kept, and what I rejected.
The rule I used: one small change at a time, read the diff, test success **and** failure.

---

## 1. Transport to the provider

**Asked for:** "The smallest possible PHP function that sends one chat request to an OpenAI-compatible endpoint
and returns the response body. No interface."

**First suggestion:** `curl_init()` / `curl_exec()`.

**What happened:** outbound cURL is disabled for this account. The call never leaves the server.

**Rejected.** Not a code problem, a platform limit.

**Second suggestion:** `file_get_contents($url, false, stream_context_create([...]))`.

**What happened:** `allow_url_fopen` is off, so the function returns `false` with no warning. This is the worst
kind of failure - the page renders an empty answer and looks "not wired up".

**Rejected.**

**Third suggestion:** `stream_socket_client('ssl://host:443')` and a hand-written request.

**Kept.** It is in `app/lib/BigModel.php::httpsPost()`, with `Accept-Encoding: identity` so the body is not
compressed, a chunked-transfer decoder, and a 20 second timeout. Tested from the live site, not the shell:
HTTP 200 with `choices[0].message.content` present.

---

## 2. Where the key lives

**Asked for:** "Where should the API key go in a PHP project?"

**First suggestion:** `config.php` in the application root with the key as a constant.

**Rejected.** The application root is inside `public_html`; `config.php` would be one misconfiguration away from
being served, and it would be in the repository. The key now lives at
`/data/home/s243190835/secrets/ai.key`, 600, in a 700 folder, outside the web root. A URL request to it returns
404 (evidence E2).

---

## 3. Who answers a dietary question

**Asked for:** "Add a system prompt so the assistant answers only from the menu."

**First version:** the model was given the menu context and the question went to it.

**What happened:** "Which dishes are vegan?" returned eight dishes, including Dorayaki, mochi ice cream and green
tea ice cream. Those rows say *vegetarian*. The model upgraded "vegetarian" to "vegan".

**Rejected the model for this class of question.** Dietary and budget questions are now answered in PHP from the
columns (`is_vegan`, `is_vegetarian`, `is_gluten_free`, `spice_level`, `price_cents`) and never reach the
provider. The model still answers the language questions ("how much is the edamame", "do you have lobster").

**Evidence:** E12 (dietary), E11 (budget), and the "computed by the site" badge on the answer bubble.

---

## 4. Arithmetic in the budget answer

**Asked for:** "Make the budget answer add the prices up correctly."

**Suggested approach:** add "be careful with arithmetic" to the system prompt.

**Rejected.** A prompt is a request, not a guarantee, and a wrong total is invisible to the guest.

**Kept:** `MenuModel::cheapestPair()` sums `price_cents` as integers and returns the pair; the sentence is built
from those numbers. "Two mains under $40" returns Spicy tofu don $14.50 + Chicken katsu curry $18.50 =
$33.00, which can be checked against the two rows.

---

## 5. Escaping

**Asked for:** "Render the answer in a bubble."

**First suggestion:** `innerHTML` for the bubble so line breaks would show.

**Rejected.** The answer is third-party text; `innerHTML` would let a model reply - or a question echoed back -
inject markup.

**Kept:** server-side `htmlspecialchars()` through `e()` for both the question and the answer, plain text nodes
in the HTML. Tested with `<script>alert(1)</script>` as the question: displayed as characters, no alert (E5).

---

## 6. The extension

**Options considered:** dietary filter buttons, budget meal planner, conversation memory, allergen warning,
most-asked questions.

**Chosen:** allergen warning - it reuses the `allergens` column, is one controller method, and has an honest
invalid case (an allergen that is not in the data). The budget planner was dropped because the budget answer
already covers it; filter buttons and conversation memory would have needed new UI at the end of the session.

---

## 7. What I would do with another hour

- A per-session rate limit on `?route=chat`, because the endpoint is public and each message costs a call.
- Cache the menu context for 60 seconds so two questions in a row do not run the query twice.
- Log the model's answer next to the question for review, without the key.
