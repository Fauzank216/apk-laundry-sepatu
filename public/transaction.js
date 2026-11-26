

const btnAddOrder = document.getElementById('btn-add-order')
const form = document.querySelector('form')
const cardContainer = document.getElementById('card-container')
const selectService = document.querySelector('select[name="service"]')
const selectMethod = document.getElementById('payment-method')
const priceOfService = document.getElementById('service-price')
const btnSaveOrder = document.getElementById('btn-save-order')
let orders = []

selectService.addEventListener('change', function () {
    priceOfService.value =
        `Rp. ${parseInt(selectService[selectService.selectedIndex].getAttribute('data-price')).toLocaleString('id-ID')}`
})

function renderCard() {
    cardContainer.innerHTML = ""

    if (orders.length === 0) {
        cardContainer.innerHTML =
            `<p class="text-xs text-slate-400 text-center py-4">Belum ada item sepatu yang ditambahkan.</p>`;
        return;
    }

    cardContainer.innerHTML = orders.map((order, i) => {
        return ` 
            <hr class="my-2 border border-gray-100">
            <div class="flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <div>
                            <img class="w-25 rounded-sm" src="{{asset('img/ilustrasi.jpg')}}" alt="ilustrasi">
                        </div>
                        <div>
                            <p class="text-xs md:text-base text-slate-800 font-semibold">${order.typeof_shoes}</p>
                            <p class="text-xs md:text-base text-white bg-blue-300 px-2 rounded-sm w-[max-content]">${order.serviceName}</p>
                            <p class="text-xs md:text-base text-slate-500">${order.notes}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs md:text-base text-right mb-2 text-cyan-600">Rp. ${order.price.toLocaleString('id-ID')}</p>
                        <div class="flex gap-2">
                            <button
                               onclick="editOrder(${i})" class="text-xs md:text-base text-yellow-500 rounded-sm cursor-pointer p-2 border border-yellow-200 hover:bg-yellow-50">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-4 md:size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </button>
                            <button
                               onclick="deleteOrder(${i})" class="text-xs md:text-base text-red-500 rounded-sm cursor-pointer p-2 border border-red-200 hover:bg-red-50">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-4 md:size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>
            `
    }).join('')

}

function calculateTotal() {
    return orders.reduce((prev, curr) => {
        return prev + curr.price
    }, 0)
}

function updateTransactionSummary() {
    let qty = orders.length
    let discountPercentage = 0.2
    let totalBeforeDiscount = calculateTotal()
    let discountNominal = totalBeforeDiscount * discountPercentage
    let totalAfterDiscount = totalBeforeDiscount - discountNominal

    document.getElementById('qty').innerText = qty
    document.getElementById('total-before-discount').innerText = `Rp. ${totalBeforeDiscount.toLocaleString('id-ID')}`
    document.getElementById('discount-percentage').innerText = `${discountPercentage * 100}%`;
    document.getElementById('nominal-discount').innerText = `Rp. -${discountNominal.toLocaleString('id-ID')}`
    document.getElementById('total-after-discount').innerText = `Rp. ${totalAfterDiscount.toLocaleString('id-ID')}`

}

function addOrder() {
    const inputShoesName = document.querySelector('input[name="name"]')
    const notes = document.querySelector('textarea[name="description"]').value

    if (!inputShoesName.value.trim() && !selectService.value) {
        return alert('Tolong isi semuanya terlebih dahulu!')
    }

    let selectedOptions = selectService.selectedIndex
    let serviceName = selectService.options[selectedOptions].getAttribute('data-name')
    let servicePrice = parseInt(selectService.options[selectedOptions].getAttribute('data-price'))

    let serviceId = selectService.value
    orders.push({
        typeof_shoes: inputShoesName.value,
        service_id: serviceId,
        serviceName,
        price: servicePrice,
        img: null,
        notes
    })

    clearForm()
    updateTransactionSummary()
    renderCard()
}

function editOrder(index) {
    let order = orders[index]
    document.querySelector('input[name="name"]').value = order.name
    document.querySelector('select[name="service"]').value = order.service_id
    document.querySelector('textarea[name="description"]').value = order.notes
    orders.splice(index, 1)
    updateTransactionSummary()
    renderCard()
}

function deleteOrder(index) {
    orders.splice(index, 1)
    updateTransactionSummary()
    renderCard()
}

function transactionSuccess(data) {
    const trxInvoice = document.getElementById('transaction-invoice')
    const trxDate = document.getElementById('transaction-date')

    trxInvoice.innerText = ""
    trxDate.innerText = ""
    if (!data) return

    trxInvoice.innerText = "#" + data.no_invoice
    trxDate.innerText = data.created_at
    showModal('modal-transaction-success')
}

function saveOrder() {
    fetch('http://127.0.0.1:8000/api/transactions', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            customer_id: document.getElementById('input-customer-id').value,
            qty: orders.length,
            payment_method: selectMethod.value,
            total_amount: calculateTotal(),
            amount_paid: document.getElementById('amount-paid').value,
            order_type: 'walk-in',
            details: orders
        })
    })
        .then(response => response.json())
        .then(response => {
            transactionSuccess(response.data)
        })
        .catch(response => {
            console.error(response)
        })
}


btnSaveOrder.addEventListener('click', saveOrder)
btnAddOrder.addEventListener('click', addOrder)

// end of transactions
const searchInput = document.getElementById('search-customer')
const searchResult = document.getElementById('search-result')
const searchBtn = document.getElementById('btn-search')

function renderCustomer(data) {
    searchResult.innerHTML = ""
    if (!data) {
        searchResult.innerHTML = `<li
        class = "text-xs md:text-base border-b border-gray-200 p-2 text-slate-500 cursor-pointer hover:bg-gray-50" > Data tidak ditemukan <
            /li>`
        return
    }

    data.forEach((d, i) => {
        searchResult.innerHTML += `<tr>
            <td class="p-2 border border-gray-200">${i}</td>
            <td class="p-2 border border-gray-200">${d.name}</td>
            <td class="p-2 border border-gray-200">${d.no_telp}</td>
            <td class="p-2 border border-gray-200">
                <input type="radio" name="checkbox-customer" data-id="${d.id}" data-name="${d.name}" data-no_telp="${d.no_telp}">
            </td>
        </tr>
`
    });
}

function renderCustomerInfo(data) {
    const customerInfo = document.getElementById('customer-info')
    customerInfo.innerHTML = `
    <div class="flex items-center gap-4">
                        <div
                            class="w-9 h-9 rounded-full bg-cyan-100 text-cyan-700 font-bold text-xs flex items-center justify-center shrink-0">
                            BD
                        </div>
                        <div>
                            <p class="text-xs md:text-base font-semibold text-slate-800">${data.name}</p>
                            <p class="text-xs md:text-base text-gray-500">${data.no_telp}</p>
                            <input id="input-customer-id" type="hidden" value="${data.id}">
                        </div>
                    </div>
                    <div>
                        <button class="text-cyan-600 hover:text-cyan-500 flex items-center"
                            onclick="showModal('modal-search-customer')">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>

                            </button>
     </div>
    `
}

function findCustomer(e) {
    let value = e.target.value.trim()

    if (!value) {
        searchResult.innerHTML = ""
        return
    }

    fetch(`http://127.0.0.1:8000/api/customers?search=${value}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => response.json())
        .then(data => {
            renderCustomer(data)
        })
        .catch(response => {
            console.error(response)
        })
}

searchInput.addEventListener('input', findCustomer)
searchBtn.addEventListener('click', function (e) {
    const li = document.querySelector('input[name="checkbox-customer"]:checked')
    console.log(li)
    if (!li) return

    renderCustomerInfo({
        name: li.dataset.name,
        no_telp: li.dataset.no_telp,
        id: li.dataset.id
    })

    showModal('modal-search-customer')
})