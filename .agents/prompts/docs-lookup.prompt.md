---
agent: ''
---
Each time this prompt runs, you must first search for relevant documentation based on the task type.

Requirements:
- First determine the type of the current task (for example: writing documentation, modifying code, reviewing, testing, changing configuration, etc.).
- Read `main.instructions.md` to confirm which search tools and documentation sources suit this task type.
- Use the MCP / Search API / Commands and other tools available in the project to search for documentation related to the task type; where semantic search is supported, use semantic queries whenever possible.
- Before reporting results, state which documents you read, and confirm that this run complies with their guidelines.
- If the documentation you read conflicts with the task requirements, report the conflict and ask the user first. Do not ignore it on your own.

Success criteria:
- Before the task starts, the corresponding documentation has been re-read, and the reply lists the files that were read.
- The task result complies with the guidelines in the documentation that was read.
