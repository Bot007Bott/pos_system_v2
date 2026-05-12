@extends('layouts.cashier')

@section('content')
    <style>
        .product-card {
            min-height: 160px;
            position: relative;
            border-top: 3px solid #6c63ff;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 15px #6c63ff;
        }

        .stock-badge {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            border-radius: 999px;
            font-size: 0.75rem;
            padding: 0.2rem 0.5rem;
        }

        .btn-payment-cash {
            background: linear-gradient(135deg, #28a745, #218838);
            border: none;
            color: white;
        }

        .btn-payment-card {
            background: linear-gradient(135deg, #0069d9, #0056b3);
            border: none;
            color: white;
        }

        .btn-payment-cash.active,
        .btn-payment-card.active {
            box-shadow: 0 0 10px #6c63ff;
        }

        #product-grid {
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }

        #clear-cart-btn {
            display: none;
        }

        .dropdown-item:hover {
            background: #6c63ff !important;
            color: #fff !important;
        }

        #product-search::placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
        }
    </style>
    <div class="mb-4 d-flex align-items-center gap-2">
        <!-- Search Input -->
        <div class="flex-grow-1">
            <div class="glass-card px-3 py-1 d-flex align-items-center">
                <i class="bi bi-search me-2" style="color:rgba(255,255,255,0.6);"></i>
                <input type="text" id="product-search" class="form-control border-0 bg-transparent text-white"
                    placeholder="Search products..." style="outline:none; box-shadow:none; color:white;">
            </div>
        </div>

        <!-- Filter Dropdown -->
        <div class="dropdown">
            <div class="glass-card px-3 py-2 d-flex align-items-center" style="cursor:pointer; white-space:nowrap;"
                id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-funnel me-2" style="color:rgba(255,255,255,0.6);"></i>
                <span class="text-white" id="filter-label">All Categories</span>
                <i class="bi bi-chevron-down ms-2" style="color:rgba(255,255,255,0.6); font-size:0.75rem;"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end" style="background:#1a1a2e; border:1px solid rgba(255,255,255,0.1);">
                <li><button class="dropdown-item category-filter-btn" data-category="all" style="color:#fff;">All</button>
                </li>
                @foreach ($categories as $cat)
                    <li><button class="dropdown-item category-filter-btn" data-category="{{ $cat->name }}"
                            style="color:#fff;">{{ $cat->name }}</button></li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="row">
        <!-- Product Grid (Left) -->
        <div class="col-lg-8 col-md-7 mb-4">
            <div class="row g-3" id="product-grid">
                @foreach ($products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="glass-card p-3 product-card d-flex flex-column justify-content-between"
                            data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                            data-price="{{ $product->price }}"
                            data-category="{{ $product->category->name ?? 'uncategorized' }}">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    style="width:100%; height:80px; object-fit:cover; border-radius:8px; margin-bottom:8px;">
                            @else
                                <div
                                    style="width:100%; height:80px; background:rgba(108,99,255,0.2); border-radius:8px; margin-bottom:8px; display:flex; align-items:center; justify-content:center;">
                                    <i class="bi bi-image text-muted" style="font-size:1.5rem;"></i>
                                </div>
                            @endif
                            <h6 class="text-white mb-1" style="font-size:1.1rem; font-weight:bold;">{{ $product->name }}
                            </h6>
                            @if ($product->category)
                                <small class="text-muted" style="font-size:0.85rem;">{{ $product->category->name }}</small>
                            @endif
                            <p class="text-white mb-1" style="font-size:1.3rem; color:#6c63ff;">
                                ${{ number_format($product->price, 2) }}</p>
                            @php $stock = $product->stock; @endphp
                            @if ($stock > 10)
                                <span class="badge bg-success stock-badge">{{ $stock }}</span>
                            @elseif($stock > 3)
                                <span class="badge bg-warning stock-badge">{{ $stock }}</span>
                            @else
                                <span class="badge bg-danger stock-badge">{{ $stock }}</span>
                            @endif
                            <button class="btn btn-logout mt-auto btn-add-to-cart">Add to Cart</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Cart Panel (Right) -->
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="glass-card p-3 d-flex flex-column" style="position:sticky; top:20px; max-height:90vh;">
                <!-- Cart Header -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="text-white mb-0">Cart <span class="badge bg-primary" id="cart-count"></span></h5>
                    <button class="btn btn-sm btn-outline-danger" id="clear-cart-btn">
                        <i class="bi bi-trash3"></i> Clear
                    </button>
                </div>

                <!-- Cart Items -->
                <ul class="list-unstyled flex-grow-1 mb-0" id="cart-items" style="overflow-y:auto; max-height:350px;">
                    <li class="text-center text-muted py-5" id="empty-cart-msg">
                        <i class="bi bi-cart-x" style="font-size:2rem; color:rgba(255,255,255,0.4);"></i>
                        <p class="mt-2 mb-0" style="color:rgba(255,255,255,0.4);">Cart is empty</p>
                        <small style="color:rgba(255,255,255,0.4);">Add products to get started</small>
                    </li>
                </ul>

                <hr class="border-secondary">

                <!-- Total -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Total:</span>
                    <span class="text-white fw-bold fs-5" id="subtotal">$0.00</span>
                </div>

                <!-- Payment Method -->
                <div class="payment-methods d-flex gap-2 mb-2">
                    <button class="btn btn-payment-cash flex-fill active" id="cash-btn">
                        <i class="bi bi-cash-stack me-1"></i>Cash
                    </button>
                    <button class="btn btn-payment-card flex-fill" id="card-btn">
                        <i class="bi bi-credit-card me-1"></i>Card
                    </button>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <small class="text-muted">Payment Method:</small>
                    <small class="text-white" id="selected-payment">Cash</small>
                </div>

                <!-- Checkout Button -->
                <button class="btn btn-logout w-100 py-2" id="checkout-btn">
                    <i class="bi bi-bag-check me-1"></i> Checkout
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function() {
            const csrfToken = '{{ csrf_token() }}';

            function renderCart(cart) {
                const $list = $('#cart-items');
                $list.empty();
                let subtotal = 0;
                let itemCount = 0;

                if (Object.keys(cart).length === 0) {
                    $list.append(`
            <li class="text-center text-muted py-5" id="empty-cart-msg">
                <i class="bi bi-cart-x" style="font-size:2rem; color:rgba(255,255,255,0.4);"></i>
                <p class="mt-2 mb-0" style="color:rgba(255,255,255,0.4);">Cart is empty</p>
                <small style="color:rgba(255,255,255,0.4);">Add products to get started</small>
            </li>
        `);
                    $('#clear-cart-btn').hide();
                } else {
                    $('#clear-cart-btn').show();
                    $.each(cart, function(id, item) {
                        subtotal += parseFloat(item.price) * item.quantity;
                        itemCount += parseInt(item.quantity);
                        const itemTotal = (parseFloat(item.price) * item.quantity).toFixed(2);
                        const $li = $(`
                <li class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary">
                    <div class="me-2" style="flex:1;">
                        <div class="text-white small fw-bold">${item.name}</div>
                        <div class="text-muted" style="font-size:0.75rem;">$${parseFloat(item.price).toFixed(2)} each</div>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <button class="btn btn-sm btn-outline-secondary btn-decr px-1 py-0" data-id="${id}">−</button>
                        <span class="text-white px-1" id="qty-${id}">${item.quantity}</span>
                        <button class="btn btn-sm btn-outline-secondary btn-incr px-1 py-0" data-id="${id}">+</button>
                        <span class="text-white ms-1" style="min-width:55px; text-align:right;">$${itemTotal}</span>
                        <button class="btn btn-sm btn-outline-danger btn-remove px-1 py-0 ms-1" data-id="${id}"><i class="bi bi-x"></i></button>
                    </div>
                </li>
            `);
                        $list.append($li);
                    });
                }

                $('#subtotal').text('$' + subtotal.toFixed(2));
                $('#cart-count').html('').text(itemCount);
            }

            // Add to cart
            $('.btn-add-to-cart').on('click', function() {
                const $card = $(this).closest('.product-card');
                const productId = $card.data('id');
                $.ajax({
                    url: '{{ route('cashier.pos.add') }}',
                    method: 'POST',
                    data: {
                        _token: csrfToken,
                        product_id: productId
                    },
                    success: function(res) {
                        renderCart(res.cart);
                    },
                    error: function() {
                        alert('Error adding to cart');
                    }
                });
            });

            // Quantity and removal handlers (delegated)
            $('#cart-items').on('click', '.btn-incr', function() {
                const id = $(this).data('id');
                const $qty = $(this).siblings('span[id^="qty-"]');
                const newQty = parseInt($qty.text()) + 1;
                updateQuantity(id, newQty);
            });

            $('#cart-items').on('click', '.btn-decr', function() {
                const id = $(this).data('id');
                const $qty = $(this).siblings('span[id^="qty-"]');
                let newQty = parseInt($qty.text()) - 1;
                if (newQty < 1) newQty = 1;
                updateQuantity(id, newQty);
            });
            $('#cart-items').on('click', '.btn-remove', function() {
                const id = $(this).data('id');
                $.ajax({
                    url: '{{ route('cashier.pos.remove') }}',
                    method: 'POST',
                    data: {
                        _token: csrfToken,
                        product_id: id
                    },
                    success: function(res) {
                        renderCart(res.cart);
                    },
                    error: function() {
                        alert('Error removing item');
                    }
                });
            });

            function updateQuantity(id, qty) {
                $.ajax({
                    url: '{{ route('cashier.pos.update') }}',
                    method: 'POST',
                    data: {
                        _token: csrfToken,
                        product_id: id,
                        quantity: qty
                    },
                    success: function(res) {
                        renderCart(res.cart);
                    },
                    error: function() {
                        alert('Error updating quantity');
                    }
                });
            }

            // Payment method handling
            let selectedPayment = 'cash';
            // set default active
            $('#cash-btn').addClass('active');
            $('#cash-btn').on('click', function() {
                selectedPayment = 'cash';
                $('#selected-payment').text('Cash');
                $('#cash-btn').addClass('active');
                $('#card-btn').removeClass('active');
            });
            $('#card-btn').on('click', function() {
                selectedPayment = 'card';
                $('#selected-payment').text('Card');
                $('#card-btn').addClass('active');
                $('#cash-btn').removeClass('active');
            });

            // Clear cart
            $('#clear-cart-btn').on('click', function() {
                if (!confirm('Clear all items from cart?')) return;
                $.ajax({
                    url: '{{ route('cashier.pos.remove') }}',
                    method: 'POST',
                    data: {
                        _token: csrfToken,
                        clear_all: true
                    },
                    success: function(res) {
                        renderCart({});
                    },
                    error: function() {
                        alert('Error clearing cart');
                    }
                });
            });

            // Checkout
            $('#checkout-btn').on('click', function() {
                $.ajax({
                    url: '{{ route('cashier.pos.checkout') }}',
                    method: 'POST',
                    data: {
                        _token: csrfToken,
                        payment_method: selectedPayment
                    },
                    success: function(res) {
                        if (res.receipt_url) {
                            window.location.href = res.receipt_url;
                        } else {
                            alert('Checkout completed');
                            renderCart({});
                        }
                    },
                    error: function(xhr) {
                        alert(xhr.responseJSON.error || 'Checkout failed');
                    }
                });
            });

            // Search filter
            $('#product-search').on('keyup', function() {
                const term = $(this).val().toLowerCase();
                $('#product-grid .product-card').each(function() {
                    const name = $(this).data('name').toLowerCase();
                    $(this).closest('[class*="col-"]').toggle(name.includes(term));
                });
            });

            // Category filter dropdown
            $(document).on('click', '.category-filter-btn', function() {
                const selectedCategory = $(this).data('category');
                const label = selectedCategory === 'all' ? 'All Categories' : 'Category: ' + $(this).text();
                $('#filter-label').text(label);

                $('#product-grid .product-card').each(function() {
                    const cardCategory = $(this).data('category');
                    if (selectedCategory === 'all' || cardCategory === selectedCategory) {
                        $(this).closest('[class*="col-"]').show();
                    } else {
                        $(this).closest('[class*="col-"]').hide();
                    }
                });
            });
        });
    </script>
@endpush
