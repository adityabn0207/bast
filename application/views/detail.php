<form action="<?php echo base_url(); ?>Ctest/Enkrip" method="post">
    <input type="text" name="data" placeholder="Masukkan teks">
    <button type="submit">Enkripsi</button>
</form>

<?php if (!empty($encrypted_data)) { ?>
    <p>Teks terenkripsi: <?php echo $encrypted_data; ?></p>
<?php } ?>
