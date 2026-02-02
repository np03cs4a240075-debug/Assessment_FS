let offset = 0;
document.getElementById("load").onclick = () => {
    fetch("ajax_load.php?offset=" + offset)
    .then(r => r.text())
    .then(d => {
        document.getElementById("posts").innerHTML += d;
        offset += 3;
    });
};
