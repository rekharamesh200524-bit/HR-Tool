<!DOCTYPE html>
<html>
<head>
    <title>Edit Department</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
</head>
<body>

<div class="vacancy-wrapper">

    <h2 class="page-title">Edit Department</h2>

    <form method="post" action="<?= site_url('masters/departments/update/'.$department['id']) ?>">
        <div class="form-group">
            <label>Department Name</label>
            <input type="text"
                   name="name"
                   value="<?= esc($department['name']) ?>"
                   required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="<?= site_url('masters/departments') ?>" class="btn btn-secondary">
            Back
        </a>
    </form>

</div>

</body>
</html>
