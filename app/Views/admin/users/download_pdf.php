<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <style>
        body { font-family: sans-serif; }
        .container { width: 100%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .profile-pic { width: 150px; height: 150px; border-radius: 50%; margin: 0 auto; display: block; }
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table th, .info-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .info-table th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>User Profile</h1>
        </div>

        <?php if (isset($profile) && isset($user)): ?>
            <img src="<?= FCPATH . 'uploads/profiles/' . $profile->image ?>" alt="Profile Picture" class="profile-pic">
            <h2 style="text-align: center;"><?= esc($profile->first_name) ?> <?= esc($profile->last_name) ?></h2>

            <table class="info-table">
                <tr>
                    <th>Matrimony ID</th>
                    <td><?= esc($profile->matrimony_id) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= esc($user->email) ?></td>
                </tr>
                <tr>
                    <th>Mobile</th>
                    <td><?= esc($user->telephone) ?></td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td><?= esc(ucfirst($user->gender)) ?></td>
                </tr>
                <tr>
                    <th>Date of Birth</th>
                    <td><?= esc($profile->dob) ?></td>
                </tr>
                <tr>
                    <th>Age</th>
                    <td><?= esc($profile->age) ?></td>
                </tr>
                <tr>
                    <th>Marital Status</th>
                    <td><?= esc($profile->materialstatus) ?></td>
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
                    <th>Father's Name</th>
                    <td><?= esc($profile->fathername) ?></td>
                </tr>
                 <tr>
                    <th>Mother's Name</th>
                    <td><?= esc($profile->mothername) ?></td>
                </tr>
                <tr>
                    <th>Family Type</th>
                    <td><?= esc($profile->familytype) ?></td>
                </tr>
            </table>
        <?php else: ?>
            <p>User data not found.</p>
        <?php endif; ?>
    </div>
</body>
</html>