<h1>User management</h1>
<?php require __DIR__ . '/errors.html.php'; ?>
<form class="search-form" method="get" action="<?= escape(pageUrl('users.php')) ?>">
    <label for="q">Find a user</label>
    <input id="q" name="q" type="search" value="<?= escape($search) ?>" placeholder="Name or email">
    <p><button type="submit">Search</button></p>
</form>
<?php if ($users === []): ?>
    <p>No users found.</p>
<?php else: ?>
<div class="table-wrap"><table>
    <thead><tr><th scope="col">User</th><th scope="col">Sign-in</th><th scope="col">Role</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><strong><?= escape($user['name']) ?></strong><br><span><?= escape($user['email']) ?></span></td>
            <td><?= escape($user['login_provider']) ?></td>
            <td><?= escape($user['role_name']) ?></td>
            <td><?= (bool) $user['is_active'] ? 'Active' : 'Suspended' ?></td>
            <td>
            <?php if ((int) $user['id'] === (int) $_SESSION['account_id']): ?>
                <span>Your account</span>
            <?php else: ?>
                <form class="inline-form" method="post" action="<?= escape(pageUrl('users.php')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= escape($_SESSION['csrf']) ?>">
                    <input type="hidden" name="account_id" value="<?= (int) $user['id'] ?>">
                    <input type="hidden" name="action" value="role">
                    <label class="sr-only" for="role-<?= (int) $user['id'] ?>">Role for <?= escape($user['name']) ?></label>
                    <select id="role-<?= (int) $user['id'] ?>" name="role">
                    <?php foreach ($roles as $role): ?><option value="<?= escape($role['name']) ?>"<?= $user['role_name'] === $role['name'] ? ' selected' : '' ?>><?= escape($role['name']) ?></option><?php endforeach; ?>
                    </select>
                    <button type="submit">Save role</button>
                </form>
                <form class="inline-form" method="post" action="<?= escape(pageUrl('users.php')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= escape($_SESSION['csrf']) ?>">
                    <input type="hidden" name="account_id" value="<?= (int) $user['id'] ?>">
                    <input type="hidden" name="action" value="active">
                    <input type="hidden" name="active" value="<?= (bool) $user['is_active'] ? '0' : '1' ?>">
                    <button class="<?= (bool) $user['is_active'] ? 'danger' : '' ?>" type="submit"><?= (bool) $user['is_active'] ? 'Suspend' : 'Activate' ?></button>
                </form>
            <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
