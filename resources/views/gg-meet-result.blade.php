<!DOCTYPE html>
<html>
<head>
    <title>Kết quả Google Meet</title>
</head>
<body>

<h2>Link Google Meet</h2>

@if($link)
    <a href="{{ $link }}" target="_blank">
        {{ $link }}
    </a>
@endif

<br><br>

<a href="/gg-meet">← Quay lại</a>

</body>
</html>