function confirmRedirect() {
    var yakin = confirm("Apakah Anda Ingin Menontonnya?");
    if (yakin) {
        window.open("https://youtu.be/ufwB9Uja_wM?si=iUPEs-FDxjZwAzg6", "_blank");
    } else {
        window.location.href = "index.html";
    }
}