<!DOCTYPE html>
<html>
<head>
    <title>Edit Location</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
</head>
<body>

<div class="vacancy-wrapper">

    <h2 class="page-title">Edit Location</h2>

    <form method="post"
          action="<?= site_url('masters/locations/update/'.$location['id']) ?>">

        <div class="form-group">
            <label>Location Name</label>
            <input type="text"
                   name="name"
                   value="<?= esc($location['name']) ?>"
                   required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="<?= site_url('masters/locations') ?>" class="btn btn-secondary">
            Back
        </a>
    </form>

</div>

</body>
</html>
