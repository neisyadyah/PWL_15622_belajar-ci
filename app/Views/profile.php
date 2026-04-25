<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Profile Information</h5>

        <table class="table">
            <tr>
                <td><b>Username</b></td>
                <td><?= $username ?></td>
            </tr>
            <tr>
                <td><b>Role</b></td>
                <td>
                    <span class="badge bg-primary"><?= $role ?></span>
                </td>
            </tr>
            <tr>
                <td><b>Email</b></td>
                <td><?= $email ?></td>
            </tr>
            <tr>
                <td><b>Login Time</b></td>
                <td><?= $login_time ?></td>
            </tr>
            <tr>
                <td><b>Status</b></td>
                <td>
                    <span class="badge bg-success"><?= $status ?></span>
                </td>
            </tr>
        </table>

    </div>
</div>

<?= $this->endSection() ?>