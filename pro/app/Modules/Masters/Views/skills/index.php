<!DOCTYPE html>
<html>
<head>
    <title>Skill Master</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
</head>
<body>

<div class="vacancy-wrapper">

    <h2 class="page-title">Skill Master</h2>

 
    <form method="post" action="<?= site_url('masters/skills/store') ?>">
        <div class="form-group">
            <label>Add Skill</label>
            <input type="text" name="name" placeholder="Eg: PHP, React" required>
        </div>

        <button class="btn btn-primary">Add</button>
    </form>

    <br>

   
    <table class="vacancy-table">
        <tr>
            <th>Skill</th>
            <th>Action</th>
        </tr>

        <?php foreach ($skills as $skill): ?>
            <tr>
                <td><?= esc($skill['name']) ?></td>
                <td>
                    <a href="<?= site_url('masters/skills/edit/'.$skill['id']) ?>"
                       class="btn btn-secondary">Edit</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>
