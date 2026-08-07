# Repo instructions for Claude

- At the start of every new session, before answering anything or loading a skill, refresh the repo first: `git fetch origin` and pull/sync the current branch against its remote (or `origin/main` if no upstream work is in progress). Never answer from a stale local checkout or from cached skill copies under `/root/.claude/skills/...` — always confirm against the actual repo contents on this branch first.
