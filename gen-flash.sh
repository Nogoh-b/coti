#!/usr/bin/env bash
set -e

# Namespace & chemin du module flash
MODULE_NS="app\\modules\\v1\\modules\\flash"
MODULE_PATH="modules/v1/modules/flash"

# 1) Génération des modèles avec Gii
echo "⏳ Génération des modèles flash…"
php yii gii/model \
  --tableName=deposit_flash \
  --modelClass=DepositFlash \
  --ns="${MODULE_NS}\\models" \
  --interactive=0

php yii gii/model \
  --tableName=eflash_personne \
  --modelClass=EflashPersonne \
  --ns="${MODULE_NS}\\models" \
  --interactive=0

php yii gii/model \
  --tableName=payer_eflash \
  --modelClass=PayerEflash \
  --ns="${MODULE_NS}\\models" \
  --interactive=0

php yii gii/model \
  --tableName=penalties \
  --modelClass=Penalty \
  --ns="${MODULE_NS}\\models" \
  --interactive=0

php yii gii/model \
  --tableName=fee_interest \
  --modelClass=FeeInterest \
  --ns="${MODULE_NS}\\models" \
  --interactive=0

echo "✅ Modèles flash générés."

# 2) Création des Controllers REST stubs
echo "⏳ Création des controllers REST flash…"
mkdir -p "$MODULE_PATH/controllers"
declare -A CONTROLLERS=(
  [DflashController]=DepositFlash
  [EflashController]=EflashPersonne
  [PayerEflashController]=PayerEflash
  [PenaltiesController]=Penalty
  [FeeInterestController]=FeeInterest
)

for ctrl in "${!CONTROLLERS[@]}"; do
  model="${CONTROLLERS[$ctrl]}"
  file="$MODULE_PATH/controllers/${ctrl}.php"
  if [[ -f "$file" ]]; then
    echo "Skip existing $file"
  else
    cat > "$file" <<EOF
<?php
namespace ${MODULE_NS}\\controllers;

use yii\\rest\\ActiveController;

class ${ctrl} extends ActiveController
{
    public \$modelClass = '${MODULE_NS}\\models\\${model}';
}
EOF
    echo "Created $file"
  fi
done
echo "✅ Controllers REST flash créés."

# 3) Scaffold des Actions
echo "⏳ Scaffold des Actions flash…"
BASE_DIR="$MODULE_PATH/controllers/actions"
MODULE_NS_ACTIONS="${MODULE_NS}\\controllers\\actions"

declare -A GROUP_ACTIONS=(
  [dflash]="ListDflashAction ViewDflashAction CreateDflashAction UpdateDflashAction DisableDflashAction MemberDflashAction TicketsAction SummaryAction"
  [eflash]="ListEflashAction ViewEflashAction CreateEflashAction RepayAction PenalizeAction MemberEflashAction DepositEflashAction"
  [payments]="ListPaymentsAction CreatePaymentAction ViewPaymentAction PayerEflashsByEflashAction PaymentsByMemberAction"
  [penalties]="ListPenaltiesAction CreatePenaltyAction"
  [fee_interest]="ListFeeInterestAction CreateFeeInterestAction"
  [reporting]="ProfitDflashAction UnpaidEflashAction PenalizedEflashAction DashboardDflashAction"
)

for group in "${!GROUP_ACTIONS[@]}"; do
  DIR="$BASE_DIR/$group"
  NS="$MODULE_NS_ACTIONS\\$group"
  mkdir -p "$DIR"
  for class in ${GROUP_ACTIONS[$group]}; do
    FILE="$DIR/$class.php"
    if [[ -f "$FILE" ]]; then
      echo "Skip existing $FILE"
    else
      cat > "$FILE" <<EOF
<?php
namespace $NS;

use yii\\rest\\Action;

/**
 * TODO: implémenter la logique de $class
 */
class $class extends Action
{
    public function run(\$id = null)
    {
        // …
    }
}
EOF
      echo "Created $FILE"
    fi
  done
done
echo "✅ Scaffold Actions flash terminé."
