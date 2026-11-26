function showModal(id, url, btn = null) {
    const modal = document.getElementById(id)

    if (modal == null) return

    clearForm()

    if (url != null && btn != null) {
        setUpForUpdate(url, btn)
    } else if (url != null) {
        setUpForDelete(url)
    }

    if (modal.classList.contains('hidden')) {
        modal.classList.remove('hidden')
        return
    }

    if (!modal.classList.contains('hidden')) {
        modal.classList.add('hidden')
        return
    }
}

function setUpForUpdate(url, btn) {
    const form = document.querySelector('#crud-form')
    const inputs = Array.from(form.querySelectorAll('.form-control'))
    const method = form.querySelector('input[name="_method"]')

    form.action = url
    method.value = 'PUT'

    inputs.forEach(input => {
        input.value = btn.getAttribute(`data-${input.name}`)
    })
}

function setUpForDelete(url) {
    const modal = document.getElementById('modal-confirm-delete')
    const form = modal.querySelector('form')
    form.action = `http://127.0.0.1:8000${url}`
}

function clearForm() {
    const form = document.querySelector('#crud-form')
    if (form != null) {
        const inputs = Array.from(form.querySelectorAll('.form-control'))
        inputs.forEach(input => {
            input.value = ""
        })
    }
}


async function getData(path) {
    try {
        const response = await fetch(`http://127.0.0.1:8000/api/${path}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })

        if (!response.ok) {
            throw new Error('Aksi gagal dilakukan')
        }

        let json = await response.json()
        return json
    } catch (error) {
        console.error(`Terjadi kesalahan : ${error}`)
    }
}

async function searching(path, key) {
    let data = await getData(`${path}?search=${key}`)
    return data
}

function addEventOnSearchInput(fn, searchId) {
    const input = document.getElementById(searchId)

    if (input) {
        input.addEventListener('input', async function (e) {
            const path = e.target.getAttribute('data-path')
            let result = await searching(path, e.target.value)
            fn(result)
        })
    }
}
