<!DOCTYPE html>
<html>
<head>
    <title>Location Master</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
</head>
<body>

<div class="vacancy-wrapper">

    <h2 class="page-title">Location Master</h2>

  
    <form method="post" action="<?= site_url('masters/locations/store') ?>">
        <div class="form-group">
            <label>Add Location</label>
            <input type="text"
                   name="name"
                   placeholder="Eg: Bangalore, Remote"
                   required>
        </div>

        <button class="btn btn-primary">Add</button>
    </form>

    <br>


    <table class="vacancy-table">
        <tr>
            <th>Location</th>
            <th>Action</th>
        </tr>

        <?php foreach ($locations as $loc): ?>
            <tr>
                <td><?= esc($loc['name']) ?></td>
                <td>
                    <a href="<?= site_url('masters/locations/edit/'.$loc['id']) ?>"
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
