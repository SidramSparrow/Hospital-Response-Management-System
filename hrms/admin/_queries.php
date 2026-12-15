<?php
/** Shared list for unread / answered queries. */
function queries_page(bool $answered): void
{
    admin_boot();
    if (is_post() && post('delete') !== '') {
        db_exec('DELETE FROM tblcontactus WHERE id = ?', [(int)post('delete')]);
        flash('ok', 'Query deleted.');
        redirect('hrms/admin/' . ($answered ? 'read-query.php' : 'unread-queries.php'));
    }
    $rows = db_all('SELECT * FROM tblcontactus WHERE IsRead IS ' . ($answered ? 'NOT ' : '') . 'NULL ORDER BY PostingDate DESC');
    page_start(['role' => 'admin', 'title' => $answered ? 'Answered queries' : 'Unread queries', 'nav' => $answered ? 'read' : 'unread',
        'sub' => $answered ? 'Messages you have already reviewed.' : 'Messages from the website contact form.']);
    echo '<div class="card flush">';
    if (!$rows) echo empty_state($answered ? 'Nothing answered yet' : 'Inbox is clear', $answered ? '' : 'New messages from the contact form appear here.', '', 'inbox');
    else { ?>
      <?= table_tools('q', 'Filter by name, email or message') ?>
      <div class="table-wrap"><table class="t" id="q"><thead><tr><th>From</th><th>Message</th><th>Received</th><?php if ($answered): ?><th>Admin remark</th><?php endif; ?><th data-noexport></th></tr></thead><tbody>
      <?php foreach ($rows as $r): ?><tr>
        <td><div class="who-cell"><?= avatar($r['fullname']) ?><div><b><?= e($r['fullname']) ?></b><small><?= e($r['email']) ?></small></div></div></td>
        <td style="max-width:340px"><?= e(mb_strimwidth((string)$r['message'], 0, 110, '…')) ?></td>
        <td class="nowrap"><?= e(fmt_date($r['PostingDate'])) ?></td>
        <?php if ($answered): ?><td style="max-width:240px"><?= e(mb_strimwidth((string)$r['AdminRemark'], 0, 80, '…')) ?></td><?php endif; ?>
        <td><div class="acts"><a class="btn sm ghost" href="<?= e(url('hrms/admin/query-details.php?id=' . (int)$r['id'])) ?>"><?= icon('eye', 15) ?><?= $answered ? 'View' : 'Open' ?></a>
          <?= action_form(url('hrms/admin/' . ($answered ? 'read-query.php' : 'unread-queries.php')), ['delete' => $r['id']], 'Delete', 'btn sm danger', 'Delete this query?') ?></div></td></tr>
      <?php endforeach; ?></tbody></table></div>
    <?php }
    echo '</div>';
    page_end();
}
