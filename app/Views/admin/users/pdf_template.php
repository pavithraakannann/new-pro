<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile PDF</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; background: #fff; margin: 0; }
        .header {
            background: #fff8e1;
            border-bottom: 4px solid #800000;
            padding: 0;
        }
        .header-title {
            color: #800000;
            font-size: 1.7em;
            font-weight: bold;
            text-align: center;
            letter-spacing: 1px;
            padding-top: 8px;
        }
        .header-contact {
            color: #000;
            font-size: 1.1em;
            text-align: center;
            padding-bottom: 4px;
        }
        .header-banner {
            width: 100%;
            height: 30px;
            background: #800000;
            color: #fff;
            text-align: center;
            font-size: 1.1em;
            font-weight: bold;
            letter-spacing: 2px;
            padding: 3px 0 0 0;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin: 0;
        }
        .main-table th, .main-table td {
            border: 1px solid #800000;
            padding: 5px 7px;
            text-align: left;
        }
        .main-table th {
            background: #ffe082;
            color: #800000;
            font-weight: bold;
            width: 22%;
        }
        .main-table td { background: #fff; }
        .photo-cell {
            text-align: center;
            vertical-align: top;
            background: #fff;
            border: 1px solid #800000;
        }
        .profile-photo {
            width: 120px;
            height: 150px;
            object-fit: cover;
            border: 2px solid #800000;
            margin: 10px auto 5px auto;
            display: block;
        }
        .side-box {
            background: #f44336;
            color: #fff;
            font-weight: bold;
            font-size: 1.1em;
            text-align: center;
            padding: 10px 0;
            border-radius: 6px;
            margin-top: 10px;
        }
        .footer {
            margin-top: 10px;
            font-size: 15px;
            text-align: center;
            color: #fff;
            background: #222;
            padding: 10px 0 8px 0;
            font-weight: bold;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-title">ஸ்ரீ ஹரி திருமண தகவல் மையம்</div>
        <div class="header-contact">www.sriharimatrimony.com | 63823 62749</div>
        <div class="header-banner">ஜோதிட நிபுணர்</div>
    </div>
    <table class="main-table">
        <tr>
            <th>பயனர் பெயர்</th>
            <td><?= esc($user['name'] ?? '') ?></td>
            <th>பயனர் எண்</th>
            <td><?= esc($user['profile_id'] ?? '') ?></td>
            <td class="photo-cell" rowspan="12">
                <?php if (!empty($user['photo'])): ?>
                    <img src="<?= base_url('uploads/'.$user['photo']) ?>" class="profile-photo" alt="Profile Photo">
                <?php else: ?>
                    <div style="width:120px;height:150px;border:1px solid #ccc;display:flex;align-items:center;justify-content:center;">No Photo</div>
                <?php endif; ?>
                <div class="side-box">வன்னியர்<br>Sub Cast Ok<br>63823 62749</div>
            </td>
        </tr>
        <tr>
            <th>திருமண நிலை</th>
            <td><?= esc($user['marital_status'] ?? '') ?></td>
            <th>பிறந்த தேதி</th>
            <td><?= esc($user['dob'] ?? '') ?></td>
        </tr>
        <tr>
            <th>பிறந்த இடம்</th>
            <td><?= esc($user['birth_place'] ?? '') ?></td>
            <th>கல்வி</th>
            <td><?= esc($user['qualification'] ?? '') ?></td>
        </tr>
        <tr>
            <th>வேலை</th>
            <td><?= esc($user['job'] ?? '') ?></td>
            <th>சம்பளம்</th>
            <td><?= esc($user['salary'] ?? '') ?></td>
        </tr>
        <tr>
            <th>உயரம்</th>
            <td><?= esc($user['height'] ?? '') ?></td>
            <th>முகவரி</th>
            <td><?= esc($user['address'] ?? '') ?></td>
        </tr>
        <tr>
            <th>தந்தை பெயர்</th>
            <td><?= esc($user['father_name'] ?? '') ?></td>
            <th>தாய் பெயர்</th>
            <td><?= esc($user['mother_name'] ?? '') ?></td>
        </tr>
        <tr>
            <th>தந்தை தொழில்</th>
            <td><?= esc($user['father_job'] ?? '') ?></td>
            <th>தாய் தொழில்</th>
            <td><?= esc($user['mother_job'] ?? '') ?></td>
        </tr>
        <tr>
            <th>உறவினர் விவரம்</th>
            <td><?= esc($user['relatives'] ?? '') ?></td>
            <th>மொபைல்</th>
            <td><?= esc($user['mobile'] ?? '') ?></td>
        </tr>
        <tr>
            <th>இமெயில்</th>
            <td><?= esc($user['email'] ?? '') ?></td>
            <th>சமூகம்</th>
            <td><?= esc($user['community'] ?? '') ?></td>
        </tr>
        <tr>
            <th>குலம்</th>
            <td><?= esc($user['caste'] ?? '') ?></td>
            <th>சப்காஸ்ட்</th>
            <td><?= esc($user['subcaste'] ?? '') ?></td>
        </tr>
        <tr>
            <th>பிறந்த நேரம்</th>
            <td><?= esc($user['birth_time'] ?? '') ?></td>
            <th>நட்சத்திரம்</th>
            <td><?= esc($user['nakshatra'] ?? '') ?></td>
        </tr>
        <tr>
            <th>ராகு / கேது</th>
            <td><?= esc($user['rahu_ketu'] ?? '') ?></td>
            <th></th>
            <td></td>
        </tr>
    </table>
    <div class="footer">
        DOCTOR BRIDES | MBBS | BDS | GOVT. JOB
    </div>
</body>
</html>
