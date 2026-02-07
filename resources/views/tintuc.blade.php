<h1>VIEW TIN TUC</h1>
<?php session(['name' => 'Khanh']); ?>
<h2>Ten hien tai la <?php echo session('name') ?></h2>
<form action="/tin-tuc" method="POST" enctype="multipart/form-data">
    @csrf
    <!-- <input type="text" name="fullname" placeholder="Ho ten">
    <input type="text" name="email" placeholder="email"> -->
    <input type="file" name="thumb">
    <button type="submit">Gui</button>
</form>