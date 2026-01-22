<!DOCTYPE html>
<html>
<head>
    <title>Department Master</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
</head>
<body>

<div class="vacancy-wrapper">

    <h2 class="page-title">Department Master</h2>

    <form method="post" action="<?= site_url('masters/departments/store') ?>">
        <div class="form-group">
            <label>Add Department</label>
            <input type="text" name="name" placeholder="Eg: IT, HR" required>
        </div>

        <button class="btn btn-primary">Add</button>
    </form>

    <br>

   
    <table class="vacancy-table">
        <tr>
            <th>Department</th>
            <th>Action</th>
        </tr>

        <?php foreach ($departments as $dept): ?>
            <tr>
                <td><?= esc($dept['name']) ?></td>
                <td>
                    <a href="<?= site_url('masters/departments/edit/'.$dept['id']) ?>"
                       class="btn btn-secondary">
                       Edit
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>
