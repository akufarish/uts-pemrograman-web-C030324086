<?php
$id = isset($_GET['id']) ? $_GET['id'] : null;
?>

<input type="text" id="id_kategori" name="id_kategori" hidden value="<?= $id ?>">

<script>
async function doDelete() {
    const id = document.getElementById("id_kategori")    

        try {
            const res = await fetch(`/api/kategori.php?id=${id.value}`, {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json"
                },
            })
            const data = await res.json()
            console.log(data);

            window.history.back()
        } catch (error) {
            console.log(error);
            
        }
}

setTimeout(async () => {
    await doDelete()
})
</script>