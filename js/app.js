                                           // Alpine
document.addEventListener('alpine:init', () => {

    Alpine.data('rupiahFormatter', () => ({
        rupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        }
    }));

    Alpine.data('products', () => ({
        items: [
            { id: 1, name: "Buket Kupu-kupu", price: 35000, image: "../foto/buket1.jpg" },
            { id: 2, name: "Buket Boneka Pink", price: 65000, image: "../foto/buket2.jpg" },
            { id: 3, name: "Buket Wisuda Uang", price: 90000, image: "../foto/buket3.jpg" },
            { id: 4, name: "Buket Boneka", price: 60000, image: "../foto/buket4.jpg" },
            { id: 5, name: "Buket Wisuda Uang + Jajan", price: 100000, image: "../foto/buket5.jpg" },
            { id: 6, name: "Buket Kerudung", price: 85000, image: "../foto/buket6.jpg" },
            { id: 7, name: "Buket Bunga", price: 90000, image: "../foto/buket7.jpg" },
            { id: 8, name: "Buket Uang + Boneka", price: 80000, image: "../foto/b1.png" },
            { id: 9, name: "Buket Bunga Kecil", price: 20000, image: "../foto/b2.png" },
            { id: 10, name: "Buket Bunga Mawar", price: 50000, image: "../foto/b14.png" },
        ],
        isGridView: true, // Default tampilan grid
        setView(view) {
            this.isGridView = view === 'grid';
        },
        addToCart(item) {
            alert(`Added to cart: ${item.name} - ${item.price}`);
        }
    }));

    Alpine.store('cart', {
        items: [],
        total: 0,
        quantity: 0,
        add(newItem) {
            //cek apakah ada barang yang sama di cart
            const cartItem = this.items.find((item) => item.id === newItem.id);

            //jika belum ada atau cart kosong
            if (!cartItem) {
                this.items.push({ ...newItem, quantity: 1, total: newItem.price });
                this.quantity++;
                this.total += newItem.price;
            } else {
                //jika barang sudah ada, cek apakah barangnya sama dengan yang ada di cart
                this.items = this.items.map((item) => {
                    //jika barang berbeda
                    if (item.id !== newItem.id) {
                        return item;
                    } else {
                        //jika barang sudah ada, maka tambah quantity dan totalnya
                        item.quantity++;
                        item.total = item.price * item.quantity;
                        this.quantity++;
                        this.total += item.price;
                        return item;
                    }
                });
            }
        },
        remove(id) {
            //ambil item yang di remove berdasarkan id
            const cartItem = this.items.find((item) => item.id === id);

            //jika item lebih dar 1
            if (cartItem.quantity > 1) {
                //Telusuri satu-satu
                this.items = this.items.map((item) => {
                    //jika bukan barang yang di klik
                    if (item.id !== id) {
                        return item;
                    } else {
                        item.quantity--;
                        item.total = item.price * item.quantity;
                        this.quantity--;
                        this.total -= item.price;
                        return item;
                    }
                })
            } else if (cartItem.quantity === 1) {
                //Jika barangnya sisa 1
                this.items = this.items.filter((item) => item.id !== id);
                this.quantity--;
                this.total -= cartItem.price;
            }
        }
    });

    Alpine.magic('rupiah', () => {
        return (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        }
    });

});


//Form Validation
// const checkoutButton = document.querySelector('.checkout-button');
// checkoutButton.disabled = true;
document.addEventListener('DOMContentLoaded', () => {
const checkoutButton = document.querySelector('#checkout-button');
if (checkoutButton) {
    checkoutButton.disabled = true; // atau false sesuai logika
} else {
    console.error('Checkout button tidak ditemukan di DOM!');
}

const form = document.querySelector('#checkoutForm');

form.addEventListener('keyup', function () {
    for (let i = 0; i < form.elements.length; i++) {
        if (form.elements[i].value.length !== 0) {
            checkoutButton.classList.remove('disabled');
            checkoutButton.classList.add('disabled');
        } else {
            return false;
        }
    }
    checkoutButton.disabled = false;
    checkoutButton.classList.remove('disabled');
});

// Kirim data Ketika tombol checkout diklik
checkoutButton.addEventListener('click', async function (e) {
    e.preventDefault();
    const formData = new FormData(form);
    const data = new URLSearchParams(formData);
    // const objData = Object.fromEntries(data); 

    // const message = formatMessage(objData);
    // window.open('http://wa.me/62882003576381?text=' + encodeURIComponent(message));


    // Minta transaction token menggunakan ajax / fetch
    try {
        const response = await fetch('../php/Order.php', {
            method: 'POST',
            body: data,
        });
        const token = await response.text();
        // console.log(token);
        window.snap.pay(token);
    } catch (err) {
        console.log(err.message);
    }
});
});
// Fitur Search
document.addEventListener('DOMContentLoaded', () => {
    const searchBar = document.getElementById('search-bar');
    const products = document.querySelectorAll('.product-item');

const noResultMessage = document.createElement('p');
noResultMessage.textContent = 'Produk tidak ditemukan';
noResultMessage.style.display = 'none';
productContainer.appendChild(noResultMessage);

    searchBar.addEventListener('input', function () {
        const query = searchBar.value.toLowerCase();
        let result = false;

        products.forEach(product => {
            const name = product.getAttribute('data-name').toLowerCase();

            if (name.includes(query)) {
                product.style.display = 'block';
                result = true;
            } else {
                product.style.display = 'none';
            }
        });
        noResultMessage.style.display = result ? 'none' : 'block';
    });
});


// Toggle class active untuk tombol burger
document.addEventListener('DOMContentLoaded', () => {

    const burgerMenu = document.querySelector('.nav-menu');
    const burgerButton = document.querySelector('.nav-menu-toggle');
    
    burgerButton.onclick = (e) => {
        burgerMenu.classList.toggle('active');
        e.preventDefault(); 
    };
    
    // Klik di luar elemen untuk menutup menu
    document.addEventListener('click', (e) => {
    
        // Jika klik bukan pada tombol burger dan bukan pada menu, hilangkan class active
        if (!burgerButton.contains(e.target) && !burgerMenu.contains(e.target)) {
            burgerMenu.classList.remove('active');
        }
    });
    });


// Toggle Class Active untuk Shopping Cart
document.addEventListener('DOMContentLoaded', () => {
const shoppingCart = document.querySelector('.shopping-cart');
document.querySelector('#shopping-cart-button').onclick = (e) => {
    shoppingCart.classList.toggle('active');
    e.preventDefault(); // Mencegah aksi default elemen <a>
};


// Klik di luar elemen
document.addEventListener('click', (e) => {
    const scButton = document.querySelector('#shopping-cart-button');
    
    // Jika klik bukan pada tombol atau shopping-cart, hilangkan class active
    if (!scButton.contains(e.target) && !shoppingCart.contains(e.target)) {
        shoppingCart.classList.remove('active');
    }
});
});