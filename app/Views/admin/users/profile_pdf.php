<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <style>
        body { font-family: sans-serif; }
        .profile-table { width: 100%; border-collapse: collapse; }
        .profile-table th, .profile-table td { border: 1px solid #ddd; padding: 8px; }
        .profile-table th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>User Profile</h1>
    <table class="profile-table">
        <tr>
            <th>Matrimony ID</th>
            <td><?= esc($profile->matrimony_id) ?></td>
        </tr>
        <tr>
            <th>Name</th>
            <td><?= esc($profile->name) ?></td>
        </tr>
        <tr>
            <th>Gender</th>
            <td><?= esc($profile->gender) ?></td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td><?= esc($profile->dob) ?></td>
        </tr>
        <tr>
            <th>Religion</th>
            <td><?= esc($profile->religion) ?></td>
        </tr>
        <tr>
            <th>Caste</th>
            <td><?= esc($profile->cast) ?></td>
        </tr>
        <tr>
            <th>Sub Caste</th>
            <td><?= esc($profile->sub_caste) ?></td>
        </tr>
        <tr>
            <th>Gowthram</th>
            <td><?= esc($profile->gowthram) ?></td>
        </tr>
        <tr>
            <th>Star</th>
            <td><?= esc($profile->nachatiram) ?></td>
        </tr>
        <tr>
            <th>Rasi</th>
            <td><?= esc($profile->rasi) ?></td>
        </tr>
        <tr>
            <th>Church Attendance</th>
            <td><?= esc($profile->church_attendance) ?></td>
        </tr>
    </table>
</body>
</html>