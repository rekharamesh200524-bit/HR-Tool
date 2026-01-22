<!DOCTYPE html>
<html>
<head>
    <title>Edit Skill</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
</head>
<body>

<div class="vacancy-wrapper">

    <h2 class="page-title">Edit Skill</h2>

    <form method="post" action="<?= site_url('masters/skills/update/'.$skill['id']) ?>">
        <div class="form-group">
            <label>Skill Name</label>
            <input type="text" name="name"
                   value="<?= esc($skill['name']) ?>" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="<?= site_url('masters/skills') ?>" class="btn btn-secondary">Back</a>
    </form>

</div>

</body>
</html>
