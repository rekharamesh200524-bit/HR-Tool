<!DOCTYPE html>
<html>
<head>
    <title>Vacancy Management</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/vacancy.css') ?>">
</head>
<body>

<div class="vacancy-wrapper">

    <h2 class="page-title">Vacancy Management</h2>

    <a href="<?= site_url('vacancy/create') ?>" class="btn btn-primary">
        Create Vacancy
    </a>

    <!-- FILTER SECTION -->
    <div class="filter-box">
        <form method="get">

            <div class="form-group">
                <label>Job Title</label>
                <select name="job_title_id">
                    <option value="">All</option>
                    <?php foreach ($jobTitles as $jt): ?>
                        <option value="<?= $jt['id'] ?>"
                            <?= ($_GET['job_title_id'] ?? '') == $jt['id'] ? 'selected' : '' ?>>
                            <?= esc($jt['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Department</label>
                <select name="department_id">
                    <option value="">All</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>"
                            <?= ($_GET['department_id'] ?? '') == $dept['id'] ? 'selected' : '' ?>>
                            <?= esc($dept['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Location</label>
                <select name="location_id">
                    <option value="">All</option>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?= $loc['id'] ?>"
                            <?= ($_GET['location_id'] ?? '') == $loc['id'] ? 'selected' : '' ?>>
                            <?= esc($loc['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="">All</option>
                    <option value="draft" <?= ($_GET['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="open" <?= ($_GET['status'] ?? '') === 'open' ? 'selected' : '' ?>>Open</option>
                    <option value="hold" <?= ($_GET['status'] ?? '') === 'hold' ? 'selected' : '' ?>>On Hold</option>
                    <option value="closed" <?= ($_GET['status'] ?? '') === 'closed' ? 'selected' : '' ?>>Closed</option>
                </select>
            </div>

            <!-- Work Mode -->
<div class="form-group">
    <label>Work Mode</label>
    <select name="work_mode">
        <option value="">All</option>
        <option value="Online"  <?= ($_GET['work_mode'] ?? '') === 'Online' ? 'selected' : '' ?>>Online</option>
        <option value="Offline" <?= ($_GET['work_mode'] ?? '') === 'Offline' ? 'selected' : '' ?>>Offline</option>
        <option value="Hybrid"  <?= ($_GET['work_mode'] ?? '') === 'Hybrid' ? 'selected' : '' ?>>Hybrid</option>
    </select>
</div>

<!-- Employment Type -->
<div class="form-group">
    <label>Employment Type</label>
    <select name="employment_type">
        <option value="">All</option>
        <option value="Full Time" <?= ($_GET['employment_type'] ?? '') === 'Full Time' ? 'selected' : '' ?>>Full Time</option>
        <option value="Part Time" <?= ($_GET['employment_type'] ?? '') === 'Part Time' ? 'selected' : '' ?>>Part Time</option>
        <option value="Contract"  <?= ($_GET['employment_type'] ?? '') === 'Contract' ? 'selected' : '' ?>>Contract</option>
    </select>
</div>

<!-- Minimum Positions -->
<div class="form-group">
    <label>Min Positions</label>
    <input type="number"
           name="min_positions"
           value="<?= esc($_GET['min_positions'] ?? '') ?>"
           placeholder="Eg: 2">
</div>

<!-- Keyword Search -->
<div class="form-group">
    <label>Search</label>
    <input type="text"
           name="keyword"
           value="<?= esc($_GET['keyword'] ?? '') ?>"
           placeholder="Ref code / Job title">
</div>

<a href="<?= site_url('vacancy') ?>" class="btn btn-light">
    Clear Filters
</a>

            <button class="btn btn-secondary">Apply Filter</button>
        </form>
    </div>

    <!-- VACANCY TABLE -->
    <table class="vacancy-table">
        <thead>
            <tr>
                <th>Ref Code</th>

                <th>Job Title</th>
                <th>Department</th>
                <th>Location</th>
                <th>Positions</th>
                <th>Status</th>
                 <th>Employment Type</th>
    <th>Work Mode</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php if (!empty($vacancies)): ?>
            <?php foreach ($vacancies as $vacancy): ?>
                <tr>
                    <td>
    <strong><?= esc($vacancy['vacancy_code']) ?></strong>
</td>

                    <td><?= esc($vacancy['job_title']) ?></td>
                    <td><?= esc($vacancy['department']) ?></td>
                    <td><?= esc($vacancy['location']) ?></td>
                    <td><?= esc($vacancy['positions']) ?></td>

                    <td>
                        <?php if ($vacancy['status'] === 'open'): ?>
                            <span class="status-open">Open</span>
                        <?php elseif ($vacancy['status'] === 'draft'): ?>
                            <span class="status-draft">Draft</span>
                        <?php elseif ($vacancy['status'] === 'hold'): ?>
                            <span class="status-hold">On Hold</span>
                        <?php else: ?>
                            <span class="status-closed">Closed</span>
                        <?php endif; ?>
                    </td>
                     <td><?= esc($vacancy['employment_type']) ?></td>

    <td>
        <span class="badge badge-mode">
            <?= esc($vacancy['work_mode']) ?>
        </span>
    </td>

   
                    <td class="action-buttons">
                        <a href="<?= site_url('vacancy/edit/'.$vacancy['id']) ?>"
                           class="btn btn-secondary">Edit</a>
                           <a href="<?= site_url('vacancy/'.$vacancy['id']) ?>"
   class="btn btn-light">
   View
</a>

                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9">No vacancies found</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
    <!-- PAGINATION -->
<div class="pagination-wrapper">
    <?= $pager->links() ?>
 

</div>


</div>

</body>
</html>
