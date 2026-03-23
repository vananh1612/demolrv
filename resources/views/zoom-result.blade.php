<!DOCTYPE html>
<html>

<head>
    <title>Kết quả Zoom</title>
</head>

<body>

    <h2>Kết quả tạo Zoom Meeting</h2>

  @if($join_url)
    <a href="{{ $join_url }}">{{ $join_url }}</a>
@else
    <h3>Lỗi:</h3>
    <pre>{{ print_r($error, true) }}</pre>
@endif
    <br><br>
    <a href="/zoom-demo">← Quay lại</a>

</body>

</html>