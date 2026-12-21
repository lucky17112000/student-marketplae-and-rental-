<?php

require_once __DIR__ . "/../controller/ManageUsersDataController.php";

$title = "Manage Users";

$subtitle = "Manage student, vendor and moderator accounts.";

require "header.php";

?>

<section class="panel">

    <h2>Accounts</h2>

    <p class="muted">
        Manage student, vendor and moderator accounts.
        Admin accounts are protected.
    </p>


    <form method="GET" class="inline-form">

        <label>

            Filter by role

            <select name="role">

                <?php

                $roles = [
                    "all" => "All roles",
                    "member" => "Students",
                    "vendor" => "Vendors",
                    "moderator" => "Moderators"
                ];

                foreach ($roles as $key => $label) {

                ?>

                    <option
                        value="<?php echo h($key); ?>"
                        <?php if ($role === $key) echo "selected"; ?>>

                        <?php echo h($label); ?>

                    </option>

                <?php } ?>

            </select>

        </label>

        <button type="submit">Filter</button>

    </form>


    <input
        class="search"
        id="table-search"
        placeholder="Search records..."
        oninput="filterRows()"
        aria-label="Search records">


    <div class="table-wrap">

        <table id="data-table">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>

            </thead>


            <tbody>

                <?php foreach ($rows as $r) { ?>

                    <tr>

                        <td>
                            <?php echo h($r["user_id"]); ?>
                        </td>

                        <td>
                            <?php echo h($r["email"]); ?>
                        </td>

                        <td>
                            <?php echo h($r["role"]); ?>
                        </td>

                        <td>

                            <form
                                method="POST"
                                action="../controller/UserController.php"
                                class="inline-form"
                                onsubmit="return confirm('Delete this user?')">

                                <?php token(); ?>

                                <input
                                    type="hidden"
                                    name="action"
                                    value="delete">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?php echo h($r["user_id"]); ?>">

                                <button
                                    class="danger"
                                    type="submit">

                                    Delete User

                                </button>

                            </form>

                        </td>

                    </tr>

                <?php } ?>


                <?php if (empty($rows)) { ?>

                    <tr>

                        <td colspan="4" class="muted">

                            No records found.

                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</section>

<?php require "footer.php"; ?>