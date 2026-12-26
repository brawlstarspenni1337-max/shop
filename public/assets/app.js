document.addEventListener('DOMContentLoaded', () => {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    
    addToCartButtons.forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            const formData = new FormData();
            formData.append('id', id);

            try {
                const response = await fetch('/cart/add', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                
                if (data.status === 'ok') {
                    document.getElementById('cart-count').textContent = data.count;
                    this.textContent = 'Добавлено!';
                    setTimeout(() => { this.textContent = 'В корзину'; }, 1000);
                } else if (data.status === 'error') {
                    window.location.href = '/login';
                }
            } catch (e) {
                console.error('Ошибка', e);
            }
        });
    });
});
