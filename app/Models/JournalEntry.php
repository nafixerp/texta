<?php
/**
 * JournalEntry Model
 */

namespace App\Models;

use App\Helpers\Database;

class JournalEntry extends BaseModel
{
    protected string $table = 'journal_entries';

    public function getItems(int $journalEntryId): array
    {
        $sql = "SELECT ji.*, la.name AS account_name, la.code AS account_code
                FROM `journal_entry_items` ji
                LEFT JOIN `ledger_accounts` la ON ji.ledger_account_id = la.id
                WHERE ji.journal_entry_id = ?
                ORDER BY ji.id ASC";
        return $this->db->fetchAll($sql, [$journalEntryId]);
    }
}
