<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini Photo Host</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 900px;
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        form {
            margin: 20px auto;
            text-align: center;
        }
        input[type="file"], input[type="text"] {
            margin: 10px 0;
            padding: 10px;
            width: 80%;
            max-width: 400px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        button {
            padding: 10px 20px;
            background: #4CAF50;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #45a049;
        }
        .preview {
            margin: 20px 0;
            text-align: center;
        }
        .preview img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .card {
            background: #fafafa;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 8px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 6px;
        }
        .card p {
            font-weight: bold;
            color: #333;
            margin-bottom: 6px;
        }
        .copy-btn {
            background: #007BFF;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            width: 100%;
            font-size: 14px;
        }
        .copy-btn:hover {
            background: #0056b3;
        }

        /* Mobile Responsive */
        @media (max-width: 600px) {
            .grid {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
                gap: 10px;
            }
            .card img {
                height: 100px;
            }
            input[type="file"], input[type="text"] {
                width: 100%;
            }
            button {
                width: 100%;
            }
        }
    </style>
    <script>
        function previewFile() {
            const preview = document.getElementById('preview-img');
            const file = document.querySelector('input[type=file]').files[0];
            const reader = new FileReader();

            reader.addEventListener("load", function () {
                preview.src = reader.result;
                preview.style.display = "block";
            }, false);

            if (file) {
                reader.readAsDataURL(file);
            }
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert("Copied Link: " + text);
            });
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>📸 vikash mini Host</h2>
        <form action="upload.php" method="post" enctype="multipart/form-data">
            <input type="file" name="image" onchange="previewFile()" required><br>
            <input type="text" name="short" placeholder="Enter short link name (e.g. banner1)" required><br>
            <button type="submit">Upload</button>
        </form>

        <div class="preview">
            <img id="preview-img" src="" style="display:none;">
        </div>

        <h2>Uploaded Photos</h2>
        <div class="grid">
            <?php
            if (file_exists("links.txt")) {
                $lines = file("links.txt");
                foreach ($lines as $line) {
                    list($shortCode, $file) = explode("|", trim($line));
                    $shortUrl = "https://" . $_SERVER['HTTP_HOST'] . "/p/" . $shortCode;
                    $imgUrl = "/uploads/" . $file;
                    echo "<div class='card'>
                            <img src='$imgUrl' alt='$shortCode'>
                            <p>$shortCode</p>
                            <button class='copy-btn' onclick=\"copyToClipboard('$shortUrl')\">Copy Link</button>
                          </div>";
                }
            }
            ?>
        </div>
    </div>
</body>
</html>
