# Changelog

## 1.3.1 - 2026-12-07

- Code-quality release: passes Moodle's plugin checks (coding style, documentation comments, stylesheet). No changes to features or settings.
- The JavaScript is rebuilt from its source with Moodle's own build tools, including the bundled three.js (same three.js version). The three.js licence text is now included (amd/src/three.LICENSE.txt).
- Stylesheet sizes that used min() and clamp() are written as width with minimum and maximum sizes, which give the same layout.
- Automated voiceover tests are updated to match how voiceover has worked since 1.2.11 to 1.2.14 (Retry-After waits, invalid text kept as a failed clip, a card with a failed clip held as a whole, pronunciation spoken as the real word). Only the tests changed.

## 1.3.0 (2026-11-26)

- **Bring your own AI.** With an LMS Labs Bring your own AI licence, writing (library content, questions, translations and group translations) follows Text and voiceover follows Voice in AI Grader Central Config. Parts set to the site's own AI run from the site straight to the provider and use no LMS Labs credits; parts left on credits work as before. The LMS Labs text route's request checks, extra instruction, response schemas and result checks are ported into the plugin and were compared with the service's code on 17,000 generated cases with no differences. A Google voice key uses the same Chirp 3 HD voices, an OpenAI key the closest OpenAI voice.
- The settings page shows which parts run on the site's own AI, and the editor names "your site's own AI" as the AI in use.
- New strings `byok_name`, `byok_settings_text`, `byok_settings_voice` in all 25 languages. No database change.

## 1.2.15 (2026-11-24)

- Fixed: installing or upgrading showed eleven "XMLDB has detected one CHAR NOT NULL column ... with '' (empty string) as DEFAULT" warnings. The columns no longer declare an empty default. Moodle was already creating them without one, so existing sites need no database change.

## 1.2.14 (2026-10-13)
(1.2.13 is kept unchanged.)
- **The card's speaker button mutes and unmutes.** Pressing it while the card is being read mutes it; pressing again carries on from the same place (nothing restarts or is skipped). Once the reading has finished, it plays the card again from the start. The Study card's Listen button works the same way (Listen, Mute, Unmute). The icon and label show the state. Closing the card still stops its voice.
- **Confetti at every round end.** When a Practice round is complete (all names placed, or every structure found), confetti falls down the whole screen for about three seconds. It never blocks clicks and is skipped when the device asks for reduced motion. The results screen celebration is unchanged.
- New strings `voicemute`, `voiceunmute` in all 25 languages (605 each). No database change.

## 1.2.13 (2026-10-12)
The voiceover says names correctly. (1.2.12 is kept unchanged.)
- **Pronunciation is spoken as the real word.** The card shows a respelling such as BRONG-kee-al tree, and the voice read its capitals letter by letter (B, R, O, N, G). The voice now says "Say it like this: bronchial tree", using the words of the name the respelling covers (all 117 cases in the libraries checked; the whole name is used when nothing matches). The respelling stays on the card for reading.
- **No more letter-by-letter reading of capitals.** Respellings inside card text are lowered for the voice, and capitalised memory words are said as words (A WET BED, SITS, SAIL, VAN, MILC as "milk", OK as "okay"). Real acronyms (ECG, CPR, LAD) stay spelt out. The text on screen is unchanged.
- **The Practice card no longer covers the model.** On wide screens the card after a correct label is docked at the top of the Names panel (the drag instructions hide while it is open), so the model and every label box stay visible. It stays open while the student picks up the next name and is replaced by the next correct label's card; closing it stops its voice. On narrow screens, where the Names panel sits below the model, it stays a compact sheet at the bottom of the model.
- Upgrade step 2026101200 queues voiceover preparation for every activity: about one new clip per card (the opening clip with the name changes), created before students need it.
- New string `voice_sayit` in all 25 languages (603 each).

## 1.2.12 (2026-10-11)
Much less voiceover to pay for, and the voice stops whenever a card closes. (1.2.11 is kept unchanged.)
- **Only the cards are voiced.** Each ticked structure's card is read in full, in Study and in the Practice pop-up card (one shared set of clips). Find prompts, questions, answer options, feedback, fixed phrases and separate name clips are no longer voiced; the Pronounce button uses the browser's own speech. Unticked structures have no voiceover. A full library now needs 25–251 clips instead of 98–640 (all 15 libraries: 1,911 instead of 4,931, down 61%).
- **Voice only in the activity language.** A card is voiced only once its content is in the activity language (approved translation). A German activity never pays for English text read by a German voice; after translation the cards are voiced in German (locale de-DE).
- **Clips are reused across activities.** The identical clip (same text, language, voice and speed) already made for another AI Anatomy activity on the site is copied instead of generated again: a second activity from the same library costs nothing.
- **No credits for a card that cannot play.** If one clip of a card fails for good (409/410/413/422), the card's other missing clips are held too (a card never plays in part); they are created when a teacher retries.
- **Voice stops with the card.** Closing a card (close button, Escape, opening another card, picking up the next label in Practice), leaving the mode, switching tab or leaving the page stops the voiceover and the browser's pronunciation speech.
- Upgrade step 2026101100 sets `voiceplaces` to `cards` and adds an index on `aianatomy_voice.hash`. Clips made earlier stay stored; nothing is deleted.
- Strings updated in all 25 languages (602 each): `voiceover_included`, `voiceprep_text`, `voice_summary`, `voiceauto_desc`, `voice_generateall`, `voice_generated`, `privacy:metadata:lmslabs_tts`.

## 1.2.11 (2026-10-10)
Fixes from the LMS Labs review of 1.2.10 (1.2.10 is kept unchanged, SHA-256 223211bc61ac003ee6bd32ae4758a967c05627e21e3d79f546c0d138584552d4).
- **Preparation always ends.** A clip that fails for good (409 conflict, 410 expired, 413/422 invalid text) keeps a failed marker and is never re-sent automatically. When every other clip is ready the activity is *incomplete*: the background task stops (no endless re-queuing), students start with the voiceover that exists, and the reason is recorded for the teacher (who can retry explicitly with Generate all voiceover). Changing texts or saving the activity clears the reason and prepares again.
- **The spoken card includes the pronunciation** shown on the card, so the voiceover reads every field the card shows.
- **Retry-After is honoured** for clips LMS Labs is still creating (202/429): Moodle does not re-send them before that time, even when several students and cron prepare at once.
- **No second charge after lost results.** An unresolved speech job older than LMS Labs' retention becomes a failed marker instead of being deleted, so no automatic request can create a new key and pay again for the same clip.
- **Upgrade keeps every teacher change.** The library refresh replaces a text only when it is still exactly what the plugin shipped before 1.2.10 (checked against fingerprints in `db/library_before_1_2_10.json`), whatever its status.
- **Large activities:** after a minute on the Preparing your voiceover screen, students can choose Start now; the voiceover keeps being prepared in the background and plays wherever it is ready. Opening an activity whose voiceover is not ready also queues background preparation (for example when LMS Labs credentials were added after the upgrade).
- Schema: `voice` defaults to 1 (upgrade step 2026101000); install.xml comments updated for `level` and `voiceplaces`. Source maps include their `file` name again. One comment in unlock.php starts with a capital (reviewer style warning); no code change there.
- Strings: `voiceprep_startnow`, `voiceprep_start` added and `voiceprep_slow` removed, all 25 languages (602 each).

## 1.2.10 (2026-10-09)
Content and voiceover review, merged onto LMS Labs' 1.2.9 (SHA-256 c8a29e03bd00a5e56ad526844d107d68b045a74cd646324833d6e5d320ca8113; its unlock, credit and playback changes are kept unchanged). Database: new field `aianatomy.voiceerror` (upgrade step 2026100900, so sites on 1.2.7 to 1.2.9 also receive it).
- **Library rewritten for every learner.** All teaching content (374 structures), all 442 questions and all 74 group tips were rewritten in simple, clear, interesting language that builds long-term memory and reads well aloud: short sentences, everyday comparisons, links to the learner's own body, no textbook lists, no symbols or abbreviations. Facts, answer positions and question counts are unchanged. A school-unsuitable wrist-bone mnemonic was replaced. Existing activities get the new text for everything teachers have not edited (edited or approved content and questions are kept).
- **No learner level.** The Learner level setting (school, vocational, diploma, university, medicine) only changed AI prompts and is removed. AI content, questions and translations now use the same simple, memorable style as the library.
- **Cards show and read every ticked field.** The Practice card after a correct label now shows all fields the teacher ticked (word origin, location, description, function, memory trick, clinical note, related structures, Latin name and pronunciation), in the same order as the Study card. The voiceover reads exactly what the card shows, in that order, including related structures, and both cards share the same audio.
- **A card is never read out in part.** If some clips of a text were missing and could not be created, the voice used to play only the ones it had. Now nothing plays until the whole text is ready.
- **Voiceover is part of every activity.** The on/off setting and the "Read aloud" places are removed: cards, prompts, questions and feedback are always voiced (the teacher still picks the voice and automatic reading; students can still mute). Existing activities are switched on by the upgrade.
- **Voiceover is prepared before students start.** A background task (`\mod_aianatomy\task\prepare_voice`) creates all clips when an activity is created, saved or its texts change, and after this upgrade. If a student opens a mode before it is finished, a *Preparing your voiceover* screen shows progress and (when students may generate audio) creates the next clips; the mode starts when everything is ready. If LMS Labs cannot create audio, the screen says so (teachers see the reason) and students can continue without voiceover. Clips use the persisted jobs and Idempotency-Keys, so none is paid twice.
- Layout-only tidy of multi-line calls in activation.php, settings.php, unlock.php and tests (no code change).
- New web service `mod_aianatomy_voice_prepare`. Strings: 9 new or changed, 14 unused removed, all 25 languages (601 each).

## 1.2.9 (2026-10-08)
The one-time 50-credit site unlock is reviewed and confirmed inside normal plugin settings rather than on a separate activation page. Central Config remains the default credential source on new and existing installations. A GET or settings save never spends credits; the server entitlement check, release SHA/price validation, pending-request protection and separately billed AI usage remain in force.

## 1.2.8 (2026-10-08)
Voiceover playback failures now reach the existing student-visible error message instead of being silently treated as successful playback. Empty clip responses are rejected, explicit retries can report failures again, and cancelled playback does not report stale errors. No speech requests, charging, permissions or database contracts change.

## 1.2.7 (2026-10-07)
Fail closed on incomplete release metadata (`zipExists` must be true). Verification only settles a pending unlock when `unlocked` is a JSON boolean; malformed values leave the outcome uncertain. Unlock success, already-unlocked and explicit refusal flags must also be genuine JSON booleans. No generation, speech, media, database or pricing changes.

## 1.2.6 (2026-10-06)
Activation corrections after LMS Labs inspected 1.2.5 (1.2.5 is kept unchanged, SHA-256 39e33d08a35e969ec0bb179587e0579e04187d09400bef8e3266622e37293a63). No database changes; generation, speech, viewer and AMD files are unchanged apart from one HTTP option (below).
- Unlock replies are read from the real LMS Labs fields: `success`, `alreadyUnlocked`, `creditsConsumed`, `entitlementSource`, `remainingCredits`, `message` (`downloadUrl` is ignored). The non-existent `creditsCharged`/`charged` are no longer read.
  - New unlock: "LMS Labs recorded N credits for this unlock" from `creditsConsumed`.
  - Recognised purchase (`creditsConsumed` 0 with `entitlementSource` marketplace or purchase): reported as activated from the existing purchase at 0 credits.
  - `alreadyUnlocked`: access granted; `creditsConsumed` is shown only as the original purchase, never as a new debit.
  - The balance LMS Labs reports and its escaped `message` are shown with the result.
- Balances per route: verify `credits` (-1 = unlimited), unlock success `remainingCredits` (may be "unlimited"), insufficient-credit errors `currentCredits`.
- 409 responses are no longer all treated as a changed price: `stale_credit_price` asks the admin to review the new price, `marketplace_entitlement_ambiguous` asks them to contact LMS Labs support (retrying will not help), and other conflicts show the server's message. The escaped server code and message are always displayed.
- Stricter eligibility: only `acquisitionMode` exactly "credit-unlock", a positive whole `creditsRequired`, a valid SHA-256, an available status (the live manifest uses "ready") and `zipExists` true may be bought. A USD-purchase release never enters the credit flow.
- Server-side HTTP requests no longer follow redirects (`allow_redirects` false), both for the activation routes (credential-bearing bodies) and for the generation routes (credential headers).
- The live release SHA and price are always read at runtime; nothing is hard-coded.
- Strings: 8 new, 2 removed, all 25 languages (607 strings each). Tests rewritten with the real response fields and the live manifest shape.

## 1.2.5 (2026-10-05)
Adds the Moodle-side activation (one-time unlock) interface. Built from the owner-supplied 1.2.4 ZIP (SHA-256 116202a58e06c2d50fa278e22245dd4350edcde4b0cb636f52a520a10221fd1d), which is kept unchanged. No database changes; AI Anatomy content, speech and text contracts and operation prices (text 3 credits, speech 1 credit) are unchanged.
- New administrator-only page **Site administration > Plugins > Activity modules > AI Anatomy activation** (`mod/aianatomy/activation.php`, capability `moodle/site:config`), also linked from the AI Anatomy settings page. It shows the credential source (Central Config or a complete standalone pair, with a link to configure Central Config), access (Not checked / Locked / Unlocked / Unable to verify), the balance (including unlimited), and the live one-time activation price with the release SHA-256 read from the LMS Labs release catalogue.
- **Check access** calls `POST /api/plugin-unlock/verify` (free). **Unlock…** first shows a confirmation with the live price; only the confirmed POST calls `POST /api/plugin-unlock` with `releaseSha256` and a numeric `expectedCredits` equal to the price shown. Immediately before buying, the plugin checks access again (never buys twice) and re-reads the catalogue; if the price or release changed, nothing is bought.
- Unlocking is disabled when the catalogue entry is missing, has no valid SHA-256 or price, is not available, or its acquisition mode does not allow credits. A balance below the price is shown as a warning (LMS Labs may recognise an existing purchase at zero credits; otherwise it refuses with 402).
- Outcomes: already unlocked, activation from an existing entitlement at 0 credits, insufficient credits, refused, and changed price are reported plainly. A charge is only reported when LMS Labs states it for this request; `creditsConsumed` is shown as history, never as a new debit. If the purchase gets no clear answer (network error, timeout, 5xx, unreadable reply), a pending marker keeps Unlock disabled until a free access check settles it.
- Every action is a POST with sesskey; nothing is bought on page load. Credentials are sent only in the server-side request bodies the contract requires and never appear in HTML, JavaScript, URLs, stored state or logs.
- The credentials status on the settings page now says that configured credentials are not proof of activation, and the missing `credentials_local` string (shown when a standalone pair is used) is added.
- New strings in all 25 languages (601 strings each). New PHPUnit test `tests/activation_test.php` (mocked LMS Labs, no credits spent).

## 1.2.4 (2026-10-04)
Fixes and improvements from classroom testing (1.2.3 is kept unchanged as a separate release). No database changes.
- Fixed "sessioncannotobtainlock" when a student moved quickly through questions with voiceover on. The voiceover, AI fill and translation services now release the Moodle session lock before calling LMS Labs, so saving answers is never blocked while audio is generated. Practice answers that fail to save are retried quietly (and sent before the attempt finishes) instead of showing an error and being lost.
- Colours: each structure on the 3D model is now tinted to match its numbered label (a lighter shade of the label colour), in Study, Practice and Test, and keeps that colour once labelled correctly (with a green glow). The label palette is new: 24 colours with white-text contrast of at least 4.6:1, neighbouring numbers far apart in hue, and no repeats until number 25 (previously 12 colours with near-duplicates, repeating from 13).
- Practice: after a correct label, a card shows the structure's name, Latin name and two key facts (function, how to remember it, clinical note or location; only fields the teacher shows students), with Listen when voiceover is on. It never blocks dragging or clicking a label box.
- Activity language: the whole activity (buttons, messages, library names) now switches to the activity language using the plugin's own translations, even when the site has no Moodle language pack for it. Teachers see a notice with a link to translate the content when structures are still in English. Library names are translated into all 24 languages.
- New strings: `lang_teachernotice` and `pack_*` (15 library names); `activitylanguage_note` and `lang_notinstalled` reworded; all 25 languages updated (538 strings each).

## 1.2.3 (2026-10-03)
Integration hardening against the LMS Labs AI Anatomy server contract (1.2.2 is kept unchanged as a separate release).
- A result that LMS Labs returned but Moodle could not store (e.g. a database error) keeps its Idempotency-Key, so the next attempt replays it within 24 hours without another debit. Only an unusable reply retires the key.
- Speech clips that end in 409 or 410 keep a failed marker: student plays and automatic reading never create a new billable key for them; only a teacher's explicit "Generate all voiceover" does. The editor shows how many clips are affected (new string `voice_failed`, all 24 translations).
- Documentation: approved billing (one-time 50 credits / US$5; 3 credits per text request; 1 credit per clip of up to 200 characters; billing only on the LMS Labs server) and the access-control summary.
- New PHPUnit test `test_failed_marker`; terminal-status test extended to 404 and 413.

## 1.2.2 (2026-10-02)
Release pipeline fixes (no functional changes for teachers or students):
- Security: `model.php` now requires login and the `mod/aianatomy:view` capability for the activity (the model URL is per activity: `model.php?id=<cmid>`). No `PARAM_RAW`/`PARAM_RAW_TRIMMED` parameters remain; voiceover text is signed after `PARAM_TEXT` cleaning so it passes web service cleaning unchanged.
- Coding style: `function (` spacing for closures; multi-line calls have the opening parenthesis last on its line and the closing parenthesis on its own line (syntax-token-identical rewrite); no line over 132 characters.
- Language: the FMA label is written out ("Foundational Model of Anatomy ID").

## 1.2.1 (2026-10-02)
- Version bump to test the release and update pipeline. No functional changes and no database changes.

## 1.2.0 (2026-10-02)
Implements the LMS Labs "AI Anatomy server contract" on the plugin side (see docs/LMSLABS_INTEGRATION.md).
- Text route is now `https://lms-labs.com/api/moodle/ai-anatomy/text`. Requests carry `metadata.operation` (content, questions, translation, grouptranslation), translations carry a structured top-level `source`, and no model override is sent (the setting is removed).
- Both routes send `X-Site-ID` + `X-API-Key` and a persisted `Idempotency-Key`. Keys and exact bodies are stored (new table `aianatomy_job`) before the first request and re-sent unchanged when polling or recovering, so nothing is charged twice. A deliberate new generation gets a new key.
- 202/429 are polled after `Retry-After` from the browser (also after a page reload, where the editor finishes unfinished jobs); 502/503/504 and network errors recover with the same key; 401/402/403/404/409/410/413/422 are reported clearly and never retried.
- Voice catalogue: the plugin reads the authenticated capabilities route, only accepts voices available for the activity language, and substitutes a same-gender voice if the catalogue changes.
- Teachers see the tariffs (3 credits per text operation, 1 per voice clip; failures free) and the credits/balance LMS Labs reports.
- 403 now explains that AI Anatomy needs its own entitlement (Language Teacher/Soft Skills do not include it).

## 1.1.1 (2026-10-01)
- The LMS Labs endpoints are built in: `https://lms-labs.com/api/moodle/ai-anatomy/generate` (text) and `https://lms-labs.com/api/moodle/ai-anatomy/speech/tts` (voiceover). The endpoint and voice-format admin settings are removed (the upgrade deletes their old values); only the Central Config credentials are needed. config.php can still force other URLs for testing.
- A 404 from LMS Labs now says the service is not available yet instead of a generic error.

## 1.1.0 (2026-10-01)
- **14 new anatomy packs** (all body systems, separate regional packs): skull; vertebral column; thoracic cage; upper limb bones; pelvis and lower limb bones; foot and ankle; heart and great vessels; brain; respiratory; digestive; urinary; muscles of the upper limb, lower limb and trunk. Every structure has written library content and there are 442 questions in all packs. Packs are grouped by body system in the activity settings.
- Tissue colours for organ and muscle packs; relationships are shown by type (Joins with, Supplies, Drains into, Works with, Opposes, and so on).
- **Activity language** (51 languages): interface, content, labels, questions and voice follow it. Interface translations for 24 languages. **Translate with AI** for content, names, questions and group names (drafts for teacher approval).
- **Voiceover** with LMS Labs text to speech (Chirp 3 HD, 8 voices): Study cards, Practice prompts, questions, Practice feedback; generated once and stored; teacher pre-generation; students can turn it off. New admin settings: text-to-speech endpoint, voice name format, student generation.
- The pack can no longer be changed once students have attempts.
- Fixed: structure names in the editor's Teaching content list were invisible with some themes (white button text).
- New tables/fields (upgrade step 2026100100): activity language, group texts, voice settings; content and question language; `aianatomy_voice` clip index.

## 1.0.2 (2026-09-28)
- Study now shows the full teaching content for every structure in the pack. Ticking structures only decides what Practice and Test assess; unticked ones show a "Not tested" tag instead of "not part of this activity".
- New activities assess the whole hand (carpals, metacarpals, phalanges) by default; the radius and ulna stay as context.
- Fixed unreadable text on a selected, unticked item in the Study list.

## 1.0.1 (2026-09-27)
- LMS Labs AI credits are now the only AI source. The "AI provider" setting, the Moodle AI option and the copy-and-paste ChatGPT prompt/import have been removed.
- Removed empty folders from the release ZIP, which caused "Extracted file not found" on install.

## 1.0.0 (2026-09-27)
First release.

- Verified 3D anatomy from BodyParts3D (right hand and wrist pack: 8 carpals, 5 metacarpals, 14 phalanges, distal radius and ulna), rendered with three.js.
- Study mode: drill-down explorer (hand, then group, then bone), exploded view with a slider, camera presets (palmar, dorsal, radial, ulnar), labels with leader lines, search in English or Latin, info card per structure (Latin name, pronunciation with "Say it", word origin, location, function, memory aid, clinical note, joins with), isolate and show in context.
- Practice mode: Label it (drag or tap-tap names onto the model), Find it (click the named bone), then questions. Hints, show answers, instant feedback, mastery tracking, "Practise weak structures".
- Test mode: Label it and questions with no help, marked on the server with per-attempt tokens, rounds locked on submit, time and attempt limits, grade split between labelling and questions, gradebook, completion.
- Teacher editor: choose structures, set anchor points on the mesh, drag label boxes, label overrides, study tip, review AI drafts (content and questions) before students see them.
- AI via LMS Labs using the site's Central Config credentials (local_aiconfig).
- Reports (structure difficulty, confusion, question accuracy, students finding it difficult; attempts with delete, regrade and download), backup and restore, privacy API, course reset, events.
