# Reflection

I built a chat assistant for Nazimi that answers only from the restaurant's SQLite menu. The design decision I
would defend is deciding per question who answers: PHP for anything countable (prices, vegan lists, budget
totals, allergens) and the model only for wording. That came from a real failure - the model listed eight
"vegan" dishes that were only vegetarian - and moving dietary filtering into code fixed it for good, because a
list built from is_vegan = 1 cannot hallucinate.

What surprised me about working with an assistant was how often the first suggestion was simply impossible
here. cURL was disabled, then file_get_contents failed silently, and the third answer - a raw TLS socket - was
the one that worked. The lesson was to test each suggestion rather than argue with it.

With another hour I would add a per-session rate limit, because the chat endpoint is public and every message
costs a provider call.
