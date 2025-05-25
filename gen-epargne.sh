#!/usr/bin/env bash
set -e

# mapping table → module path
declare -A tables=(
  [epargne_account]=models
  [transaction_epargne_account]=models
  [document_kyc_saving_account]=models
  [projet_epargne]=models
  [bank_system]=models
  [product_market]=models
)

MODULE_DIR="modules/v1/modules/epargne"
MODEL_DIR="$MODULE_DIR/models"
CONTROLLER_DIR="$MODULE_DIR/controllers"
MODULE_NAMESPACE="app\\modules\\v1\\modules\\epargne"

# Crée les dossiers s'ils n'existent pas
mkdir -p "$MODEL_DIR"
mkdir -p "$CONTROLLER_DIR"

for table in "${!tables[@]}"; do
  # Génère le nom de classe : epargne_account → EpargneAccount
  className="$(echo "$table" | sed -r 's/(^|_)([a-z])/\U\2/g')"

  echo "🔧 Génération du modèle : $className à partir de $table"

  php yii gii/model \
    --tableName="$table" \
    --modelClass="$className" \
    --ns="${MODULE_NAMESPACE}\\models" \
    --interactive=0

  controllerPath="${CONTROLLER_DIR}/${className}Controller.php"

  if [ ! -f "$controllerPath" ]; then
    echo "📦 Génération du controller REST pour : $className"

    php yii gii/controller \
      --controllerClass="${MODULE_NAMESPACE}\\controllers\\${className}Controller" \
      --baseClass="yii\\rest\\ActiveController" \
      --interactive=0

    echo "📝 Insertion de modelClass dans $controllerPath"
    sed -i "/class ${className}Controller extends/a \ \ \ \ public \$modelClass = '${MODULE_NAMESPACE}\\\\models\\\\${className}';" "$controllerPath"
  else
    echo "⚠️ Le contrôleur ${className}Controller existe déjà, aucune modification."
  fi
done

echo "✅ Tous les modèles et contrôleurs REST ont été générés avec succès."
