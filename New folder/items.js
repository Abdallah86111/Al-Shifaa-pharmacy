fetch('items.json')
           .then(response => response.json())
           .then(data =>{
            const swiper_items_sale= document.getElementById
            ("swiper_items_sale")
            all_products_json= data
            data.forEach(product => {
                if(product.old_price){
                    swiper_items_sale.innerHTML+=`
                     <div class="product">
                        <div class="icons">
                            <span><i onclick="addToCart(${product.id},this)" class="fa-solid fa-cart-arrow-down"></i></span>
                            <span><i class="fa-solid fa-heart"></i></span>
                            <span><i class="fa-solid fa-share"></i></span>
                        </div>
                        <div class="img_product">
                            <img src="${product.img}" alt="">
                            <img class="img_hover" src="" alt="">
                        </div>
                        <h3 class="name_product"><a href="#">${product.name}</a></h3>
                        <div class="price">
                            <p><span>${product.price}L.E</span></p>
                            <p class="old_price">${product.old_price}L.E</p>
                        </div>
                    </div>`
                }
            });
           })