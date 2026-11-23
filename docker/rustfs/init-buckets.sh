#!/bin/sh
# Cria os buckets (se ainda não existirem) e aplica a política de leitura
# pública no bucket público. Idempotente: pode rodar a cada `sail up`.
set -eu

ENDPOINT="http://rustfs:9000"
PRIVATE_BUCKET="${AWS_BUCKET:-private}"
PUBLIC_BUCKET="${AWS_PUBLIC_BUCKET:-public}"

for bucket in "$PRIVATE_BUCKET" "$PUBLIC_BUCKET"; do
    if aws --endpoint-url "$ENDPOINT" s3api head-bucket --bucket "$bucket" >/dev/null 2>&1; then
        echo "Bucket '$bucket' já existe."
    else
        aws --endpoint-url "$ENDPOINT" s3api create-bucket --bucket "$bucket"
        echo "Bucket '$bucket' criado."
    fi
done

sed "s/__PUBLIC_BUCKET__/$PUBLIC_BUCKET/g" /docker/rustfs/public-read-policy.json > /tmp/public-read-policy.json
aws --endpoint-url "$ENDPOINT" s3api put-bucket-policy --bucket "$PUBLIC_BUCKET" --policy file:///tmp/public-read-policy.json
echo "Política de leitura pública aplicada em '$PUBLIC_BUCKET'."
