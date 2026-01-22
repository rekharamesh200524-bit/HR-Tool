<!DOCTYPE html>
<html>
<head>
    <title>Edit Job Title</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
</head>
<body>

<div class="vacancy-wrapper">

    <h2 class="page-title">Edit Job Title</h2>

    <form method="post"
          action="<?= site_url('masters/jobtitles/update/'.$jobTitle['id']) ?>">

        <div class="form-group">
            <label>Job Title Name</label>
            <input type="text"
                   name="name"
                   value="<?= esc($jobTitle['name']) ?>"
                   required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="<?= site_url('masters/jobtitles') ?>" class="btn btn-secondary">
            Back
        </a>
    </form>

</div>

</body>
</html>
