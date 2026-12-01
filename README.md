# SARI-AI Development Toolkit

Universal, reusable AI development toolkit for Antigravity. Project-independent and modular.

## Design principles

**Analyze → Discuss → Recommend → Propose → Approve → Implement → Validate**

SARI-AI does not immediately implement project-changing requests. It first performs focused, read-only project analysis, discusses a recommended solution and scope, and waits for explicit approval.

## Package contents

- `Sari_agent.md`: master instruction
- `.agents/rules/sari-core.md`: Antigravity persistent core rule
- `.agents/agents/`: modular specialist agents
- `.agents/skills/`: on-demand Skills (discussion-first, project analysis, implementation, debugging, validation, planning, checkpoints)

## Use in Antigravity

1. Copy `Sari_agent.md` to the project root.
2. Copy the `.agents/` folder into the project root.
3. Open/reopen the workspace or refresh customization discovery as needed.
4. Review that SARI's core rule and Skills are visible to Antigravity.
5. Use SARI for project tasks. It should discuss and request approval before edits.

## Universal usage

This toolkit does not prescribe a particular programming language, framework, database, platform, or project type. Project-specific constraints belong in the project itself.

## Important

The package is a starter toolkit. Review permission settings and project-specific security constraints before allowing agent execution. SARI's chat approval protocol complements—but does not replace—Antigravity's permission controls.

- `gentelella-slim` Skill (**Laravel Web/Blade only**): selective Gentelella integration, documentation/source audit, dependency and asset slimming, local-only runtime, and approval gate. Not for Flutter Android/iOS or Flutter widgets.

## Technology-specific scope

- Gentelella Slim is restricted to Laravel web applications and Blade-based panels (Admin, Super Admin, Seller, etc.).
- Flutter mobile UI must use Flutter-native widgets and is outside the Gentelella Skill scope.
