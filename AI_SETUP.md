# Configure the AI assistant

The assistant calls OpenAI's Responses API from PHP. It needs a valid API key
with API access and billing enabled. The key stays on the server and is not
stored in the database, source code, or browser.

For general-knowledge questions, the assistant uses OpenAI's built-in web
search before answering and shows clickable source links in the chat. This
requires `OPENAI_API_KEY` to be configured and may incur additional API usage
costs. The assistant does not search the web to guess personal facts about the
portfolio owner. Without the API key, it can still answer from published
portfolio content, but general web questions report that live search is not
configured.
Portfolio-specific answers continue to rely on published portfolio content
and approved FAQs; web search is not used to guess personal facts about the
portfolio owner.

## Apache on Windows

1. Create an API key in your OpenAI account.
2. Open the Apache configuration file used by this site. In a typical XAMPP
   installation, this is `C:\xampp\apache\conf\httpd.conf`.
3. Add these lines to the global server configuration or the site's
   `<VirtualHost>` block. Replace the placeholder with your actual key:

   ```apache
   SetEnv OPENAI_API_KEY "replace-with-your-real-api-key"
   SetEnv OPENAI_MODEL "gpt-4.1-mini"
   ```

4. Save the Apache configuration and restart Apache. `SetEnv` is provided by
   Apache's `mod_env`; make sure that module is enabled.
5. Sign in and open
   `http://localhost/personal-website/admin/ai.php`. The status should show
   the key as configured. Use the preview chat to test the assistant.

`OPENAI_MODEL` is optional; when omitted, PHP uses `gpt-4.1-mini`. If the admin
page still reports that the key is missing, verify that you edited the
configuration used by the running Apache instance and restarted it.

Do not put the key in JavaScript, a public page, or a committed file. Do not
share the key in chat. The server also needs PHP's cURL extension enabled and
outbound HTTPS access to `api.openai.com`.

## Conversation history

The public chat sends visitor questions and recent chat context to the AI
provider. Successful questions and replies are also saved in the
`ai_conversations` and `ai_messages` tables so administrators can review them
under **AI Conversations**. Helpful/not-helpful ratings are saved with the
assistant response and shown in its conversation details. The feature stores a
hash of the PHP session ID, not the raw session ID, and does not collect visitor
names, email addresses, or IP addresses. There is no automatic
transcript-retention period; remove old records from the database when they are
no longer needed.

For an existing database, apply `database/migrations/006_ai_assistant.sql`.
New installations can use the table definitions in `database/database.sql`.
To enable public helpful/not-helpful ratings and show them in conversation
details, also apply `database/migrations/013_ai_feedback.sql` to an existing
database.

## AI FAQs

Manage FAQs from **AI FAQs** in the admin navigation. Draft entries remain
private; published questions and answers are included in the assistant's
knowledge and may be sent to the AI provider when a visitor asks a question.
The FAQ table is created by the same migration.
