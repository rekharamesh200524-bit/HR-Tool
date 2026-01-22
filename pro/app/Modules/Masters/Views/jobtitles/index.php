<!DOCTYPE html>
<html>
<head>
    <title>Job Title Master</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
</head>
<body>

<div class="vacancy-wrapper">

    <h2 class="page-title">Job Title Master</h2>

  
    <form method="post" action="<?= site_url('masters/jobtitles/store') ?>">
        <div class="form-group">
            <label>Add Job Title</label>
            <input type="text"
                   name="name"
                   placeholder="Eg: Software Engineer"
                   required>
        </div>

        <button class="btn btn-primary">Add</button>
    </form>

    <br>

    
    <table class="vacancy-table">
        <tr>
            <th>Job Title</th>
            <th>Action</th>
        </tr>

        <?php foreach ($jobTitles as $title): ?>
            <tr>
                <td><?= esc($title['name']) ?></td>
                <td>
                    <a href="<?= site_url('masters/jobtitles/edit/'.$title['id']) ?>"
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
