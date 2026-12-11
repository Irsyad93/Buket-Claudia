document.addEventListener("DOMContentLoaded", () => {
    const gridViewBtn = document.getElementById("gridView");
    const listViewBtn = document.getElementById("listView");
    const productContainer = document.getElementById("productContainer");

    gridViewBtn.addEventListener("click", () => {
        productContainer.classList.remove("list-view");
        productContainer.classList.add("grid-view");
        gridViewBtn.classList.add("active");
        listViewBtn.classList.remove("active");
    });

    listViewBtn.addEventListener("click", () => {
        productContainer.classList.remove("grid-view");
        productContainer.classList.add("list-view");
        listViewBtn.classList.add("active");
        gridViewBtn.classList.remove("active");
        
    });
});

