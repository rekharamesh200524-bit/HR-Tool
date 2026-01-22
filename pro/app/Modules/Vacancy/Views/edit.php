<!DOCTYPE html>
<html>
<head>
    <title>Edit Vacancy</title>
</head>
<body>

<h2>Edit Vacancy</h2>

<form method="post" action="<?= site_url('vacancy/update/'.$vacancy['id']) ?>">
    <div class="form-group">
    <label>Vacancy Reference</label>
    <input type="text"
           value="<?= esc($vacancy['vacancy_code']) ?>"
           readonly>
</div>


    <label>Job Title</label>
    <select name="job_title_id">
        <?php foreach ($jobTitles as $jt): ?>
            <option value="<?= $jt['id'] ?>"
                <?= $vacancy['job_title_id'] == $jt['id'] ? 'selected' : '' ?>>
                <?= esc($jt['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Department</label>
    <select name="department_id">
        <?php foreach ($departments as $dept): ?>
            <option value="<?= $dept['id'] ?>"
                <?= $vacancy['department_id'] == $dept['id'] ? 'selected' : '' ?>>
                <?= esc($dept['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Location</label>
    <select name="location_id">
        <?php foreach ($locations as $loc): ?>
            <option value="<?= $loc['id'] ?>"
                <?= $vacancy['location_id'] == $loc['id'] ? 'selected' : '' ?>>
                <?= esc($loc['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <div class="form-group">
    <label>Vacancy Status</label>
    <select name="status" required>
        <option value="draft" <?= $vacancy['status']=='draft' ? 'selected' : '' ?>>Draft</option>
        <option value="open" <?= $vacancy['status']=='open' ? 'selected' : '' ?>>Open</option>
        <option value="hold" <?= $vacancy['status']=='hold' ? 'selected' : '' ?>>On Hold</option>
        <option value="closed" <?= $vacancy['status']=='closed' ? 'selected' : '' ?>>Closed</option>
    </select>
</div>

<div class="form-group">
    <label>Number of Positions</label>
    <input type="number"
           name="positions"
           min="1"
           value="<?= esc($vacancy['positions']) ?>"
           required>
</div>



    <button type="submit">Update</button>

</form>

</body>
</html>
