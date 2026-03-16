import './bootstrap';
var picture=document.getElementById("picture")

picture.addEventListener("change", (e) => {
    add_perview_tag()
    const data=new Blob([picture.files[0]],{type:"image/jpeg"})
    const dataURL=URL.createObjectURL(data)
    preview(dataURL)
})
document.getElementById("send").onclick = function() {
    add_perview_tag()
    const data=new Blob([picture.files[0]],{type:"image/jpeg"})
    const dataURL=URL.createObjectURL(data)
    preview(dataURL)
}
function add_perview_tag(){
    document.getElementById("preview").innerHTML='<h3>預覽</h3><img id="image" src="" alt="upload_image">'
}

function preview(Src){
    document.getElementById("image").src=Src
}