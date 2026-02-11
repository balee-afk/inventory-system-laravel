<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold text-dark mb-0">
            {{ __('New Transaction') }}
        </h2>
    </x-slot>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Transaction Details</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="transaction_date" class="form-label">Date</label>
                        <input type="datetime-local" class="form-control @error('transaction_date') is-invalid @enderror" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d\TH:i')) }}" required>
                        @error('transaction_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="transaction_type" class="form-label">Type</label>
                        <select class="form-select @error('transaction_type') is-invalid @enderror" id="transaction_type" name="transaction_type" required>
                            <option value="">Select Type</option>
                            <option value="IN" {{ old('transaction_type') == 'IN' ? 'selected' : '' }}>Stock IN (Purchase/Return)</option>
                            <option value="OUT" {{ old('transaction_type') == 'OUT' ? 'selected' : '' }}>Stock OUT (Sale/Usage)</option>
                        </select>
                        @error('transaction_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3" id="supplier_field" style="{{ old('transaction_type') == 'IN' ? 'display: block;' : 'display: none;' }}">
                        <label for="supplier_id" class="form-label">Supplier (Pemasok)</label>
                        <select class="form-select @error('supplier_id') is-invalid @enderror" id="supplier_id" name="supplier_id">
                            <option value="">-</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                         @error('supplier_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">Select Supplier for Stock IN.</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="product_id" class="form-label">Product</label>
                        <select class="form-select @error('product_id') is-invalid @enderror" id="product_id" name="product_id" required>
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }} 
                                    data-price="{{ $product->price_per_unit }}"
                                    data-selling-price="{{ $product->selling_price }}"
                                    data-supplier-id="{{ $product->supplier_id ?? '' }}">
                                    {{ $product->name }} (Stock: {{ $product->total_stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="price_per_unit" class="form-label">Price per Unit (Rp)</label>
                        <input type="number" class="form-control" id="price_per_unit" value="0" min="0">
                        <div class="form-text text-muted">Auto-filled, but editable.</div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity') }}" required min="1">
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="total_price" class="form-label">Total Amount (Rp)</label>
                        <input type="number" class="form-control @error('total_price') is-invalid @enderror" id="total_price" name="total_price" value="{{ old('total_price') }}" required min="0" readonly>
                        @error('total_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Transaction</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script to auto-calculate total price -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productSelect = document.getElementById('product_id');
            const quantityInput = document.getElementById('quantity');
            const pricePerUnitInput = document.getElementById('price_per_unit');
            const totalPriceInput = document.getElementById('total_price');
            const typeSelect = document.getElementById('transaction_type');
            const supplierSelect = document.getElementById('supplier_id');
            const supplierField = document.getElementById('supplier_field');

            // Store original options
            const originalOptions = Array.from(productSelect.options);

            function toggleSupplierAndFilter() {
                const type = typeSelect.value;
                const selectedSupplierId = supplierSelect.value;
                
                // Toggle Supplier Field Visibility
                if (type === 'IN') {
                    supplierField.style.display = 'block';
                } else {
                    supplierField.style.display = 'none';
                    supplierSelect.value = ""; // Reset supplier
                }

                // Filter Products
                productSelect.innerHTML = ''; // Clear current options
                
                // Add default option
                const defaultOption = originalOptions[0].cloneNode(true);
                productSelect.appendChild(defaultOption);

                originalOptions.forEach(option => {
                    if (option.value === "") return; // Skip default

                    const productSupplierId = option.getAttribute('data-supplier-id');

                    if (type === 'IN') {
                        if (selectedSupplierId === "" || productSupplierId == selectedSupplierId) {
                             productSelect.appendChild(option.cloneNode(true));
                        }
                    } else {
                        productSelect.appendChild(option.cloneNode(true));
                    }
                });
            }

            function updateUnitPrice() {
                const selectedOption = productSelect.options[productSelect.selectedIndex];
                if (!selectedOption) return;

                const type = typeSelect.value;
                let basePrice = 0;

                if (type === 'OUT') {
                    basePrice = parseFloat(selectedOption.getAttribute('data-selling-price')) || 0;
                    // Fallback to cost price if selling price is 0?
                    if (basePrice === 0) {
                         basePrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
                    }
                } else {
                    basePrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
                }

                pricePerUnitInput.value = basePrice;
                calculateTotal();
            }

            function calculateTotal() {
                const price = parseFloat(pricePerUnitInput.value) || 0;
                const quantity = parseFloat(quantityInput.value) || 0;
                
                const total = price * quantity;
                totalPriceInput.value = total > 0 ? total : 0;
            }

            productSelect.addEventListener('change', updateUnitPrice);
            pricePerUnitInput.addEventListener('input', calculateTotal);
            quantityInput.addEventListener('input', calculateTotal);
            typeSelect.addEventListener('change', function() {
                toggleSupplierAndFilter();
                updateUnitPrice();
            });
            supplierSelect.addEventListener('change', toggleSupplierAndFilter);
            
            // Run on load
            toggleSupplierAndFilter();
        });
    </script>
</x-app-layout>
