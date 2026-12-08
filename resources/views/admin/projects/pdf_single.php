
<?php
/** @var \App\Models\GalasusIT $project */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Detail Project - <?= htmlspecialchars($project->title, ENT_QUOTES, 'UTF-8') ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .gambar {
            width: 300px;
            height: auto;
        }
    </style>
</head>

<body>

    <h2>Detail Project</h2>

    <table>
        <tr>
            <th colspan="2" style="text-align: center;">

                <?php
                $imagePath = public_path('images/' . $project->image);
                ?>

                <?php if (!empty($project->image) && file_exists($imagePath)): ?>

                    <img
                        src="<?= $imagePath ?>"
                        alt="<?= htmlspecialchars($project->title, ENT_QUOTES, 'UTF-8') ?>"
                        class="gambar"
                    >

                <?php else: ?>

                    Tidak ada gambar

                <?php endif; ?>

            </th>
        </tr>

        <tr>
            <th colspan="2">Detail Project</th>
        </tr>

        <tr>
            <th>Judul</th>
            <td><?= htmlspecialchars($project->title, ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

        <tr>
            <th>Deskripsi</th>
            <td><?= htmlspecialchars($project->description, ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

        <tr>
            <th>Teknologi</th>
            <td><?= htmlspecialchars($project->teknologi ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

        <tr>
            <th>Status</th>
            <td><?= htmlspecialchars($project->status ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

    </table>

</body>
</html>
