#!/usr/bin/env bash
set -e

# (1) Chemin vers vos actions epargne
BASE_DIR="modules/v1/modules/epargne/controllers/actions"
# (2) Namespace de base pour vos Actions
MODULE_NS="app\\modules\\v1\\modules\\epargne\\controllers\\actions"

# (3) Définition des groupes et de leurs Actions
declare -A GROUP_ACTIONS=(
  [accounts]="ListAccountsAction ViewAccountAction CreateAccountAction UpdateAccountAction DisableAccountAction EnableAccountAction ListInactiveAccountsAction BalanceAction ActivityAction SummaryAction"
  [transactions]="ListTransactionsAction ViewTransactionAction CreateTransactionAction UpdateTransactionAction DisableTransactionAction AccountTransactionsAction MemberTransactionsAction SearchTransactionsAction TransferAction"
  [projects]="ListProjectsAction ViewProjectAction CreateProjectAction UpdateProjectAction DisableProjectAction EnableProjectAction MemberProjectsAction StatusProjectAction ProjectTransactionsAction"
  [banks]="ListBanksAction ViewBankAction CreateBankAction UpdateBankAction DisableBankAction EnableBankAction ListDisabledBanksAction"
  [products]="ListProductsAction ViewProductAction CreateProductAction UpdateProductAction DisableProductAction EnableProductAction ListDisabledProductsAction"
  [reporting]="MonthlyReportAction SummaryReportAction GoalProgressAction TopSaversAction DashboardAction"
  [notifications]="ReminderAction GoalReachedAction AccountStatusAlertAction"
  [audit]="AuditAccountAction AuditProjectAction AuditTransactionAction VerifyAccessAction TokenUsageAction"
)

# (4) Boucle de génération
for group in "${!GROUP_ACTIONS[@]}"; do
  DIR="$BASE_DIR/$group"
  NS="$MODULE_NS\\$group"
  mkdir -p "$DIR"
  for class in ${GROUP_ACTIONS[$group]}; do
    FILE="$DIR/$class.php"
    if [[ -f "$FILE" ]]; then
      echo "Skip existing $FILE"
      continue
    fi
    cat > "$FILE" <<EOF
<?php
namespace $NS;

use yii\\rest\\Action;

class $class extends Action
{
    /**
     * TODO: implémenter la logique de $class
     * Vous pouvez récupérer \$this->modelClass ou injecter vos modèles custom.
     */
    public function run(\$id = null)
    {
        // …
    }
}
EOF
    echo "Created $FILE"
  done
done
