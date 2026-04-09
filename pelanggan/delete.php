<?php
$id = isset($_GET['id']) ? $_GET['id'] : null;
?>

<input type="text" id="id_pelanggan" name="id_pelanggan" hidden value="<?= $id ?>">

<script>
async function doDelete() {
    const id = document.getElementById("id_pelanggan")    

        try {
            const res = await fetch(`/api/pelanggan.php?id=${id.value}`, {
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