# BlackCat Automation Suite

Repo pro robotic process automation (RPA) hooks, CLI automations. Integruje s orchestrator, governance.

## Stage 1 Deliverables

- `config/example.automation.php` – reference configuration se secrets resolvery (`${env:VAR}` a `${file:path}`).
- `playbooks/` – ukázkový playbook `onboard-tenant.php` s message + HTTP kroky.
- `bin/automation` – CLI (`list`, `inspect`, `run`, `metrics`) využívající `AutomationRunner`.
- Core runtime (`src/*`) zahrnuje validaci playbooků, registraci task handlerů, telemetry collector a bezpečnostní toggly pro HTTP/Shell.

### Příklady

```bash
# Vylistuj playbooky
blackcat-automation/bin/automation list

# Inspekce playbooku
blackcat-automation/bin/automation inspect onboard-tenant

# Spuštění (dry-run)
AUTOMATION_CONFIG=blackcat-automation/config/example.automation.php \
  blackcat-automation/bin/automation run onboard-tenant --var tenant=acme --var environment=dev
```
