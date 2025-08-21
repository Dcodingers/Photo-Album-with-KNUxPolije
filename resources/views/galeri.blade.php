<!DOCTYPE html>
<html>
<head>
    <title>Galeri Kenangan WFK</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: auto; padding: 20px; }
        .gallery { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 20px;}
        .gallery img { width: 100%; height: auto; border: 1px solid #ddd; }
        form { border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <h1>Galeri Kenangan WFK</h1>

    <form action="/upload" method="POST" enctype="multipart/form-data">
        @csrf <div>
            <label for="title">Photo Title:</label><br>
            <input type="text" id="title" name="title" required>
        </div>
        <br>
        <div>
            <label for="photo_file">Pick a Photo:</label><br>
            <input type="file" id="file_foto" name="photo_file" required>
        </div>
        <br>
        <button type="submit">Upload Photo</button>
    </form>

    <hr>

    <h2>Koleksi Foto</h2>
    <div class="gallery">
        @foreach ($photos as $photo)
            <div>
                <img src="{{ Storage::url($photo->path_file) }}" alt="{{ $photo->title }}">
                <p>{{ $photo->title }}</p>
            </div>
        @endforeach
    </div>

</body>
</html>