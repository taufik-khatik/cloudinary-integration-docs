<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cloudinary Upload — Laravel Demo</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 20px; }
        h1 { color: #3448c5; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 4px; font-weight: bold; }
        input[type="file"] { display: block; margin-top: 4px; }
        button { background: #3448c5; color: white; padding: 10px 24px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2336b0; }
        #result { margin-top: 24px; padding: 16px; background: #f0f4ff; border-radius: 6px; display: none; }
        #result img { max-width: 100%; margin-top: 12px; border-radius: 6px; }
        .error { background: #fff0f0; color: #c00; padding: 12px; border-radius: 4px; margin-top: 12px; }
    </style>
</head>
<body>

<h1>☁️ Cloudinary Upload — Laravel</h1>

{{-- Image Upload Form --}}
<form id="uploadForm" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="image">Select Image (JPEG, PNG, GIF, WebP — max 10MB):</label>
        <input type="file" id="image" name="image" accept="image/*" required>
    </div>
    <button type="submit">Upload to Cloudinary</button>
</form>

<div id="result">
    <strong>✅ Upload Successful!</strong>
    <p><strong>Public ID:</strong> <code id="publicId"></code></p>
    <p><strong>Secure URL:</strong> <a id="urlLink" href="#" target="_blank">Open Image</a></p>
    <img id="previewImg" src="" alt="Uploaded image preview">
</div>

<div id="error" class="error" style="display:none;"></div>

<script>
document.getElementById('uploadForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const token    = document.querySelector('meta[name="csrf-token"]').content;

    document.getElementById('result').style.display = 'none';
    document.getElementById('error').style.display  = 'none';

    try {
        const response = await fetch('{{ route("cloudinary.upload") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token },
            body: formData,
        });

        const data = await response.json();

        if (data.success) {
            document.getElementById('publicId').textContent   = data.public_id;
            document.getElementById('urlLink').href           = data.secure_url;
            document.getElementById('urlLink').textContent    = data.secure_url;
            document.getElementById('previewImg').src         = data.secure_url;
            document.getElementById('result').style.display  = 'block';
        } else {
            throw new Error(data.message);
        }

    } catch (err) {
        document.getElementById('error').textContent        = '❌ Error: ' + err.message;
        document.getElementById('error').style.display      = 'block';
    }
});
</script>

</body>
</html>
