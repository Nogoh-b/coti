# /c/xampp1/htdocs/Mendo-coti/gen-wallet-models.sh
#!/usr/bin/env bash
set -e

MODULE_NS="app\\modules\\v1\\modules\\wallet"

# wallet
php yii gii/model \
  --tableName=wallet \
  --modelClass=Wallet \
  --ns="${MODULE_NS}\\models" \
  --interactive=0

# transaction_wallet
php yii gii/model \
  --tableName=transaction_wallet \
  --modelClass=TransactionWallet \
  --ns="${MODULE_NS}\\models" \
  --interactive=0

# transaction_type_wallet
php yii gii/model \
  --tableName=transaction_type_wallet \
  --modelClass=TransactionTypeWallet \
  --ns="${MODULE_NS}\\models" \
  --interactive=0

echo "✅ Modèles wallet générés."
