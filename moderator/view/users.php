<?php
// /users
if (!defined("MODERATOR_VIEW")) { exit; }
$title = "Verify Users";
require __DIR__ . "/header.php";
?>

<section class="panel">
    <input type="search" id="search" placeholder="Search name or email" aria-label="Search users">
    <div class="table-wrap">
        <table id="records">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Account</th>
                    <th>Verification</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $row) { ?>
                    <tr>
                        <td><?php echo h($row["name"]); ?></td>
                        <td><?php echo h($row["email"]); ?></td>
                        <td><?php echo h($row["role"]); ?></td>
                        <td><?php echo h($row["status"]); ?></td>
                        <td><span class="badge"><?php echo h($row["verification_status"]); ?></span></td>
                        <td>
                            <?php if ($row["status"] === "active") { ?>
                                <form method="post" action="index.php?page=users" class="inline">
                                    <?php token(); ?>
                                    <input type="hidden" name="action" value="verify">
                                    <input type="hidden" name="id" value="<?php echo h($row["user_id"]); ?>">
                                    <select name="status" aria-label="Verification status">
                                        <?php foreach (["pending", "verified", "rejected"] as $status) { ?>
                                            <option value="<?php echo h($status); ?>"
                                                <?php if ($status === $row["verification_status"]) { echo "selected"; } ?>>
                                                <?php echo h(ucfirst($status)); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <button type="submit">Save</button>
                                </form>
                            <?php } else { ?>
                                Inactive account
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                <?php if (empty($users)) { ?>
                    <tr><td colspan="6">No student or vendor accounts found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . "/footer.php"; ?>
