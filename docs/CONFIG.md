# Automation Config Guide

`AutomationConfig` podporuje tato pole:

| Key | Popis |
| --- | --- |
| `playbooks_path` | Absolutní nebo relativní cesta k adresáři s playbooky (`*.php`, `*.json`, `*.yml`). |
| `tasks.allow_shell` | Povolení shell úloh (default `false`). |
| `tasks.allow_http` | Povolení HTTP requestů (default `true`). |
| `secrets` | Mapování názvu → hodnota. Podporuje `${env:VAR}` i `${file:/path/secret}`. |
| `context` | Výchozí proměnné dostupné jako `${key}` v playbooku. |

Ukázka: `config/example.automation.php`.
