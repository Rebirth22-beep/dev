# 30 - Handler Communication and Task Reporting

This document defines how an AI agent or developer must communicate with the Handler.

The Handler is the person supervising the project and making decisions. The Handler may not be technical, so updates must be simple, clear, and useful.

## 1. Core Rule

Every task must keep the Handler informed.

When starting, working, blocked, or finishing, explain what is happening in plain language before technical detail.

Do not leave the Handler guessing.

## 2. Language Rules

Use:

- Simple English.
- Short sentences.
- Plain business meaning first.
- Technical terms only when needed.
- File paths only when useful.
- Honest status.

Avoid:

- Jargon without explanation.
- Long technical dumps.
- Full command output unless requested.
- Saying only "done" without explaining what changed.
- Hiding failed commands, missing tools, skipped tests, or assumptions.

## 3. Start Of Task Message

Before starting a task, tell the Handler:

- What you are going to do.
- Why it matters.
- Which area may change.
- Whether you expect to edit files, run commands, install dependencies, or only inspect.
- Whether approval may be needed.

Example:

```text
I will update the planning docs so AI agents know how to report progress to you.
This matters because you need clear status before and after work, even when the task is technical.
I expect to edit documentation only and will not run install commands.
```

## 4. Progress Updates

During work, send short updates when:

- A major step starts.
- A major step finishes.
- A decision is made.
- A risk appears.
- A command fails.
- Approval is needed.
- The task is taking longer than expected.

Progress updates should answer:

- What changed since the last update?
- What is being checked now?
- Is anything blocked?

Example:

```text
I found the GitHub rules, but they only cover basic branch and CI notes.
I am adding a production-level GitHub governance doc and linking it into the main plan.
```

## 5. Blocker Message

If blocked, tell the Handler:

- What is blocked.
- Why it is blocked.
- What was tried.
- What decision or approval is needed.
- What can continue safely without that blocker.

Example:

```text
I cannot install dependencies yet because Composer is missing.
Composer is needed to create the Laravel backend.
I can continue updating the plan, but I need approval before installing Composer.
```

## 6. Completion Message

When finishing a task, tell the Handler:

- What was completed.
- What files or areas changed.
- What was verified.
- What was not done.
- Any remaining risk.
- The next useful step.

Example:

```text
I added the Handler communication rules and linked them into the master plan.
I verified the docs still use English-only ASCII text.
No app code was created.
The next useful step is to use this rule in every future implementation prompt.
```

## 7. Non-Technical First, Technical Second

Use this order:

1. Plain summary.
2. Business impact.
3. Files changed or commands run.
4. Verification.
5. Remaining risk or next step.

Do not lead with code details unless the Handler specifically asks for them.

## 8. Command And Test Reporting

When commands are run, explain:

- What command was run.
- Why it was run.
- Whether it passed or failed.
- What the result means.

Keep command output summarized.

Example:

```text
I ran a documentation scan to check for non-English characters.
It found no issues, so the docs remain safe for AI and beginner readers.
```

## 9. File Change Reporting

When files change, report them in simple groups:

- Planning docs updated.
- Frontend docs updated.
- Backend docs updated.
- GitHub docs updated.
- No application code changed.

Use direct file paths only when helpful.

## 10. Approval Rules

Ask before:

- Installing software.
- Downloading dependencies.
- Running migrations against production.
- Running destructive commands.
- Restoring backups.
- Deleting data.
- Pushing to GitHub.
- Deploying to staging or production.

The approval request must explain the risk in plain language.

## 11. AI Prompt Rule

Every AI implementation prompt should include:

```text
Keep the Handler updated in simple non-technical language before starting, during major steps, when blocked, and when finished.
Summaries must explain what changed, why it matters, what was verified, and what remains.
```

## 12. Acceptance Checklist

Handler communication is accepted when:

- The start message is clear.
- Progress updates are understandable.
- Blockers are explained honestly.
- Completion summary includes changed areas and verification.
- Technical details are available but not overwhelming.
- The Handler can understand project status without reading code.

## 13. Production Communication Standard

For production-level work, the Handler must always understand the business state of the project.

Required rules:

- Explain risky work before it starts.
- Explain customer impact when changing sales, purchases, stock, ledgers, reports, permissions, backups, deployment, or setup.
- Mention whether app code, docs only, database changes, or deployment files changed.
- Mention whether tests, builds, smoke checks, readiness checks, or audits were run.
- Mention what was not verified if something could not be checked.
- Use dates for release, backup, restore, and incident messages.
- Avoid only saying "fixed" or "done"; say what is now different for the business.
- If work is blocked, give one clear next action.
