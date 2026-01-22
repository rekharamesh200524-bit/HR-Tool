<!DOCTYPE html>
<html>
<head>
    <title>Create Vacancy</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/hr-theme.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/vacancy.css') ?>">

    <style>
        
        .skill-dropdown {
            display: none;
            position: absolute;
            background: #fff;
            border: 1px solid #ccc;
            width: 100%;
            max-height: 160px;
            overflow-y: auto;
            z-index: 20;
        }
    </style>
</head>
<body>

<div class="vacancy-wrapper">

    <h2 class="page-title">Create New Vacancy</h2>

    <form action="<?= site_url('vacancy/store') ?>" method="post">

       
        <div class="form-group">
            <label>Job Title</label>
            <select name="job_title_id" required>
                <option value="">Select</option>
                <?php foreach ($jobTitles as $jt): ?>
                    <option value="<?= $jt['id'] ?>"><?= esc($jt['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>


     
<div class="form-group">
    <label>Number of Positions</label>
    <input type="number"
           name="positions"
           min="1"
           required
           >
</div>


       
        <div class="form-group">
            <label>Department</label>
            <select name="department_id" required>
                <option value="">Select</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?= $dept['id'] ?>"><?= esc($dept['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

       
        <div class="form-group">
            <label>Location</label>
            <select name="location_id" required>
                <option value="">Select</option>
                <?php foreach ($locations as $loc): ?>
                    <option value="<?= $loc['id'] ?>"><?= esc($loc['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        
        <div class="form-group">
            <label>Employment Type</label>
            <select name="employment_type" required>
                <option value="">Select</option>
                <option>Full Time</option>
                <option>Part Time</option>
                <option>Contract</option>
            </select>
        </div>

       
        <div class="form-group">
            <label>Work Mode</label>
            <div class="radio-group">
                <label><input type="radio" name="work_mode" value="Online" required> Online</label>
                <label><input type="radio" name="work_mode" value="Offline"> Offline</label>
                <label><input type="radio" name="work_mode" value="Hybrid"> Hybrid</label>
            </div>
        </div>


       
<div class="form-group">
    <label>Vacancy Status</label>
    <select name="status" required>
        <option value="draft">Draft</option>
        <option value="open">Open</option>
        <option value="hold">On Hold</option>
        <option value="closed">Closed</option>
    </select>
</div>


        <!-- Skills -->
        <div class="form-group" style="position:relative;">
            <label>Skills</label>

            <input type="text"
                   id="skillSearch"
                   placeholder="Search skills (eg: PHP, React)"
                   autocomplete="off">

            <div id="skillDropdown" class="skill-dropdown">
                <?php foreach ($skills as $skill): ?>
                    <div class="skill-option"
                         data-id="<?= $skill['id'] ?>"
                         data-name="<?= esc($skill['name']) ?>">
                        <?= esc($skill['name']) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="selectedSkills" class="selected-skills"></div>
            <div id="skillInputs"></div>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Vacancy</button>
            <a href="<?= site_url('vacancy') ?>" class="btn btn-secondary">Cancel</a>
        </div>

    </form>

</div>

<script>
const searchInput  = document.getElementById('skillSearch');
const dropdown     = document.getElementById('skillDropdown');
const selectedBox  = document.getElementById('selectedSkills');
const hiddenInputs = document.getElementById('skillInputs');

let selectedSkills = {};

searchInput.addEventListener('keyup', function () {
    const value = this.value.toLowerCase();
    let hasMatch = false;

    dropdown.querySelectorAll('.skill-option').forEach(option => {
        const name = option.dataset.name.toLowerCase();
        if (name.includes(value) && value !== '') {
            option.style.display = 'block';
            hasMatch = true;
        } else {
            option.style.display = 'none';
        }
    });

    dropdown.style.display = hasMatch ? 'block' : 'none';
});

document.querySelectorAll('.skill-option').forEach(option => {
    option.addEventListener('click', function () {
        const id   = this.dataset.id;
        const name = this.dataset.name;

        if (selectedSkills[id]) return;

        selectedSkills[id] = true;

        const tag = document.createElement('span');
        tag.className = 'skill-tag';
        tag.innerHTML = name + ' <b>×</b>';
        selectedBox.appendChild(tag);

        const input = document.createElement('input');
        input.type  = 'hidden';
        input.name  = 'skills[]';
        input.value = id;
        hiddenInputs.appendChild(input);

        tag.querySelector('b').onclick = function () {
            delete selectedSkills[id];
            tag.remove();
            input.remove();
        };

        searchInput.value = '';
        dropdown.style.display = 'none';
    });
});
</script>

</body>
</html>
