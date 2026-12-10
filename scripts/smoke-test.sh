#!/usr/bin/env bash
# Teste rápido do EventControl. Execute com o Docker já iniciado.
set -euo pipefail
API="${API_URL:-http://localhost:8081}"
WEB="${WEB_URL:-http://localhost:8080}"
for rota in health clientes equipamentos pedidos; do
  resposta=$(curl -fsS --max-time 10 "$API/$rota")
  if [[ "$rota" == health ]]; then
    grep -Eq '"status"[[:space:]]*:[[:space:]]*"ok"' <<< "$resposta"
  else
    grep -Eq '"data"[[:space:]]*:[[:space:]]*\[' <<< "$resposta"
  fi
  echo "OK: GET /$rota"
done
curl -fsS --max-time 10 "$WEB/" | grep -qi 'EventControl'
echo 'OK: interface web'
status=$(curl -sS --max-time 10 -o /dev/null -w '%{http_code}' -H 'Content-Type: application/json' -d '{}' "$API/equipamentos")
[[ "$status" == 422 ]] || { echo "Falha: esperado HTTP 422, recebido $status"; exit 1; }
echo 'OK: rejeicao de equipamento invalido'
echo 'Smoke test concluido com sucesso.'
