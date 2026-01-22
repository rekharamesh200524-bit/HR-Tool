<!DOCTYPE html>
<html>
<head>
    <title>Vacancy Details</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/vacancy.css') ?>">
</head>
<body>

<div class="vacancy-wrapper">

    <div class="detail-header">
        <h2>
            <?= esc($vacancy['vacancy_code']) ?>
        </h2>

        <span class="status-badge status-<?= esc($vacancy['status']) ?>">
            <?= ucfirst($vacancy['status']) ?>
        </span>
    </div>

    <table class="detail-table">
        <tr>
            <th>Job Title</th>
            <td><?= esc($vacancy['job_title']) ?></td>
        </tr>
        <tr>
            <th>Department</th>
            <td><?= esc($vacancy['department']) ?></td>
        </tr>
        <tr>
            <th>Location</th>
            <td><?= esc($vacancy['location']) ?></td>
        </tr>
        <tr>
            <th>Employment Type</th>
            <td><?= esc($vacancy['employment_type']) ?></td>
        </tr>
        <tr>
            <th>Work Mode</th>
            <td><?= esc($vacancy['work_mode']) ?></td>
        </tr>
        <tr>
            <th>Positions</th>
            <td><?= esc($vacancy['positions']) ?></td>
        </tr>
        <tr>
            <th>Created On</th>
            <td><?= date('d M Y', strtotime($vacancy['created_at'])) ?></td>
        </tr>
        <tr>
            <th>Last Updated</th>
            <td><?= date('d M Y', strtotime($vacancy['updated_at'])) ?></td>
        </tr>
    </table>

    <div class="skills-section">
        <h4>Skills</h4>

        <?php if (!empty($skills)): ?>
            <?php foreach ($skills as $skill): ?>
                <span class="skill-tag"><?= esc($skill['name']) ?></span>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No skills specified</p>
        <?php endif; ?>
    </div>

    <div class="detail-actions">
        <a href="<?= site_url('vacancy/edit/'.$vacancy['id']) ?>" class="btn btn-secondary">
            Edit
        </a>

        <?php if ($vacancy['status'] !== 'closed'): ?>
            <a href="<?= site_url('vacancy/close/'.$vacancy['id']) ?>" class="btn btn-danger">
                Close Vacancy
            </a>
        <?php endif; ?>

        <a href="<?= site_url('vacancy') ?>" class="btn btn-light">
            Back to List
        </a>
    </div>

</div>

</body>
</html>
