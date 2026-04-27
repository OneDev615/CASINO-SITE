# Hierarchy System Roadmap (Admin -> Agents -> Players)

## Phase 1 - Data Foundation (done)
- Add hierarchical fields on `users`:
  - `account_type`, `parent_userid`, `created_by_userid`, `is_active`
  - `transfer_daily_limit`, `transfer_single_limit`, `commission_bps`
- Add closure table `users_tree_paths` for scalable descendant checks.
- Add credits ledger `credits_ledger` for traceability.
- Add `commission_levels` for future multi-level commissions.

Migration file:
- `db_migration_hierarchy_heidisql.sql`

## Phase 2 - Secure Backend Rules (done, v1)
API endpoints added in `api.php`:
- `GET /api/hierarchyMe`
- `GET /api/hierarchyTree`
- `POST /api/hierarchyCreateAccount`
- `POST /api/hierarchyMintCredits` (admin only)
- `POST /api/hierarchyTransferCredits`
- `GET /api/hierarchyTransactions`
- `GET /api/hierarchyStats`
- `POST /api/hierarchyRebuildPaths` (admin only)

Rules implemented:
- Only admin/agents create accounts.
- New account is always linked to creator as parent.
- Admin can mint internal credits.
- Transfers:
  - Allowed to descendants.
  - Allowed upward only to direct parent.
  - Lateral/non-linked transfers are blocked.
- Quotas checked (`transfer_single_limit`, `transfer_daily_limit`).
- Full ledger entry for every mint/transfer/reclaim.

## Phase 3 - Agent/Admin UI (next)
- Admin:
  - tree view of all accounts
  - mint credits
  - create agents and players
  - manage quotas and commission settings
- Agent:
  - see subtree
  - create child accounts
  - credit/debit players
  - view transaction history

## Phase 4 - Commission Engine (next)
- Define commission attribution for each transfer event by level depth.
- Persist commission operations as `credits_ledger.tx_type = commission`.
- Add admin controls for commission levels.

## Phase 5 - Hardening (next)
- Add anti-race controls and idempotency keys for credit transfers.
- Add audit dashboard and anomaly detection basics.
- Add pagination/filtering for large histories and large trees.

## Minimal Test Sequence
1. Execute SQL migration in HeidiSQL:
   - `db_migration_hierarchy_heidisql.sql`
2. Log in as admin.
3. Rebuild tree paths:
   - `POST /api/hierarchyRebuildPaths`
4. Create an agent:
   - `POST /api/hierarchyCreateAccount`
5. Mint credits to agent:
   - `POST /api/hierarchyMintCredits`
6. Create player under agent:
   - `POST /api/hierarchyCreateAccount` (while logged as agent)
7. Transfer agent -> player:
   - `POST /api/hierarchyTransferCredits`
8. Reclaim player -> parent agent:
   - `POST /api/hierarchyTransferCredits`

