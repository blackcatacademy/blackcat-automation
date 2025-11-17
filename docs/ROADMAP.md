# blackcat-automation Roadmap

**Role**: RPA/workflow automation.

**Key Integrations**: Scripted automations that complement orchestrator/governance workflows.

## Status
- Stage 1 – ✅ foundation CLI (`bin/automation`), config loader, telemetry skeletons.
- Stage 2 – 🚧 pending integration with orchestrator + governance event bus.
- Stage 3+ – scheduled per below roadmap.

## Stage 1 – Foundation
- Confirm owners, objectives, and dependencies.
- Wire configuration/CLI scaffolding so blackcat-automation services run locally.
- Capture security/performance baselines while aligning with shared crypto/auth/database contracts.

## Stage 2 – Integration
- Connect with `blackcat-orchestrator` (launch/run automation) and `blackcat-governance` (policy-driven approvals) via `message.emit`.
- Expand tests (unit, contract, smoke) around `TaskRegistry` + HTTP/message adapters and document installer hooks.
- Emit telemetry/metrics compatible s `blackcat-observability` (Prometheus exporter, trace context).

## Stage 3 – Advanced Capabilities
- Deliver differentiating features promised in RPA/workflow automation. scope.
- Harden multi-tenant, HA, and governance controls.
- Publish guides + API surface for AI installer + marketplace discovery.

## Follow-ups
- Iterate with `ECOSYSTEM.md` updates and cross-repo RFCs.
- Track adoption metrics through blackcat-usage + payout incentives.

## Stage 4 – Cross-Ecosystem Automation
- Wire blackcat-automation services into installer/orchestrator pipelines for push-button deployments.
- Expand contract tests covering dependencies listed in ECOSYSTEM.md.
- Publish metrics/controls so observability, security, and governance repos can reason about blackcat-automation automatically.

## Stage 5 – Continuous AI Augmentation
- Ship AI-ready manifests/tutorials enabling GPT installers to compose blackcat-automation stacks autonomously.
- Add self-healing + policy feedback loops leveraging blackcat-agent, blackcat-governance, and marketplace signals.
- Feed anonymized adoption data to blackcat-usage and reward contributors via blackcat-payout.
