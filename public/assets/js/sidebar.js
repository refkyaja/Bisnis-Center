let sidebarApp = null
let btnToggleSidebar = null
let btnMobileMenu = null
let backdropSidebar = null
let namaUserSidebar = null
let emailUserSidebar = null
let wadahAvatarSidebar = null
let inputCariSidebar = null
let modalProfilBackdrop = null

function updateStateAplikasi(minimize) {
	if (minimize) {
		document.body.classList.add('sidebar-minimized')
		localStorage.setItem('sidebarMinimized', 'true')
	} else {
		document.body.classList.remove('sidebar-minimized')
		localStorage.setItem('sidebarMinimized', 'false')
	}
}

function inisialisasiSidebar() {
	sidebarApp = document.getElementById('sidebarApp')
	btnToggleSidebar = document.getElementById('btnToggleSidebar')
	btnMobileMenu = document.getElementById('btnMobileMenu')
	backdropSidebar = document.getElementById('sidebarBackdrop')
	namaUserSidebar = document.getElementById('sidebarNamaUser')
	emailUserSidebar = document.getElementById('sidebarEmailUser')
	wadahAvatarSidebar = document.getElementById('sidebarAvatar')
	inputCariSidebar = document.getElementById('inputCariSidebar')

	const isMinimized = localStorage.getItem('sidebarMinimized') === 'true'
	if (isMinimized && window.innerWidth >= 992) {
		document.body.classList.add('sidebar-minimized')
	}

	if (btnToggleSidebar) {
		btnToggleSidebar.addEventListener('click', function () {
			const statusSekarang = document.body.classList.contains('sidebar-minimized')
			updateStateAplikasi(!statusSekarang)
		})
	}

	if (btnMobileMenu) {
		btnMobileMenu.addEventListener('click', function () {
			if (sidebarApp) {
				sidebarApp.classList.add('buka-mobile')
			}
			if (backdropSidebar) {
				backdropSidebar.classList.add('aktif')
			}
		})
	}

	if (backdropSidebar) {
		backdropSidebar.addEventListener('click', function () {
			tutupSidebarMobile()
		})
	}

	if (inputCariSidebar) {
		inputCariSidebar.addEventListener('keypress', function (e) {
			if (e.key === 'Enter') {
				const query = inputCariSidebar.value.trim()
				if (query !== '') {
					window.location.href = '/shop?search=' + encodeURIComponent(query)
				}
			}
		})
	}

	const btnChatBaru = document.getElementById('btnChatBaruSidebar')
	if (btnChatBaru) {
		btnChatBaru.addEventListener('click', function () {
			sessionStorage.removeItem('ai_messages')
			sessionStorage.removeItem('ai_recom')
			if (window.location.pathname.includes('ai.html') || window.location.pathname.includes('/ai')) {
				window.location.reload()
			} else {
				window.location.href = '/ai'
			}
		})
	}

	const infoProfil = document.querySelector('.sidebar-profil-info')
	if (infoProfil) {
		infoProfil.addEventListener('click', bukaModalProfil)
	}

	const btnProfilHeader = document.getElementById('btnHeaderProfil')
	if (btnProfilHeader) {
		btnProfilHeader.addEventListener('click', bukaModalProfil)
	}

	perbaruiBadgeSidebar()
	muatUserSidebar()
}

function tutupSidebarMobile() {
	if (sidebarApp) {
		sidebarApp.classList.remove('buka-mobile')
	}
	if (backdropSidebar) {
		backdropSidebar.classList.remove('aktif')
	}
}

function buatModalProfil(dataUser) {
	if (document.getElementById('modalProfilUserBackdrop')) {
		return
	}

	const backdrop = document.createElement('div')
	backdrop.className = 'modal-profil-backdrop'
	backdrop.id = 'modalProfilUserBackdrop'

	const nama = dataUser.nama || 'Pengguna Bisnis Center'
	const email = dataUser.email || 'user@bisniscenter.com'
	const inisial = nama.charAt(0).toUpperCase()
	let avatarHtml = inisial
	if (dataUser.foto) {
		avatarHtml = `<img src="${dataUser.foto}" class="w-100 h-100 rounded-circle" style="object-fit: cover;" alt="${nama}">`
	}

	let totalItemKeranjang = 0
	const simpananKeranjang = localStorage.getItem('keranjang')
	if (simpananKeranjang) {
		try {
			const arr = JSON.parse(simpananKeranjang)
			if (Array.isArray(arr)) {
				for (let i = 0; i < arr.length; i++) {
					totalItemKeranjang += (arr[i].jumlah || 1)
				}
			}
		} catch (e) {}
	}

	let totalPesanan = 0
	const simpananPesanan = localStorage.getItem('pesananSaya')
	if (simpananPesanan) {
		try {
			const arrPesanan = JSON.parse(simpananPesanan)
			if (Array.isArray(arrPesanan)) {
				totalPesanan = arrPesanan.length
			}
		} catch (e) {}
	}

	const kartu = document.createElement('div')
	kartu.className = 'modal-profil-card'

	kartu.innerHTML = `
		<div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
			<h5 class="fw-bold mb-0 text-dark">Profil Pengguna</h5>
			<button type="button" class="btn-close" id="btnTutupModalProfil" aria-label="Close"></button>
		</div>
		<div class="text-center my-3">
			<div class="mx-auto mb-2 d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 68px; height: 68px; border-radius: 50%; background: #eef5f2; color: #233b33; font-size: 1.6rem; border: 2px solid #3b5d50; overflow: hidden;">
				${avatarHtml}
			</div>
			<h5 class="fw-bold text-dark mb-1" id="modalProfilNamaTeks">${nama}</h5>
			<p class="text-muted small mb-2" id="modalProfilEmailTeks">${email}</p>
			<span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill" style="font-size: 0.75rem;">Member Aktif Bisnis Center</span>
		</div>
		<div class="row g-2 my-3 text-center">
			<div class="col-6">
				<div class="p-2 rounded bg-light border">
					<div class="small text-muted">Item Keranjang</div>
					<div class="fw-bold fs-5 text-dark" id="modalProfilCountKeranjang">${totalItemKeranjang}</div>
				</div>
			</div>
			<div class="col-6">
				<div class="p-2 rounded bg-light border">
					<div class="small text-muted">Total Pesanan</div>
					<div class="fw-bold fs-5 text-dark" id="modalProfilCountPesanan">${totalPesanan}</div>
				</div>
			</div>
		</div>
		<div class="d-flex flex-column gap-2 mt-4">
			<a href="/shop" class="btn btn-outline-secondary w-100 py-2 d-flex align-items-center justify-content-center gap-2">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
				<span>Belanja Produk</span>
			</a>
			<button class="btn btn-outline-danger w-100 py-2 d-flex align-items-center justify-content-center gap-2 fw-semibold" id="btnKeluarModalAksi">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
				<span>Keluar / Log Out</span>
			</button>
		</div>
	`

	backdrop.appendChild(kartu)
	document.body.appendChild(backdrop)
	modalProfilBackdrop = backdrop

	const btnTutup = document.getElementById('btnTutupModalProfil')
	if (btnTutup) {
		btnTutup.addEventListener('click', tutupModalProfil)
	}

	backdrop.addEventListener('click', function (e) {
		if (e.target === backdrop) {
			tutupModalProfil()
		}
	})

	const btnKeluarAksi = document.getElementById('btnKeluarModalAksi')
	if (btnKeluarAksi) {
		btnKeluarAksi.addEventListener('click', konfirmasiKeluar)
	}
}

function bukaModalProfil() {
	let dataUser = { nama: 'Pengguna Bisnis Center', email: 'user@bisniscenter.com' }
	const simpanan = localStorage.getItem('wc_user')
	if (simpanan) {
		try {
			dataUser = JSON.parse(simpanan)
		} catch (e) {}
	}

	buatModalProfil(dataUser)

	if (modalProfilBackdrop) {
		modalProfilBackdrop.classList.add('aktif')
	}
}

function tutupModalProfil() {
	if (modalProfilBackdrop) {
		modalProfilBackdrop.classList.remove('aktif')
	}
}

function konfirmasiKeluar(e) {
	if (e) e.preventDefault()
	const yakin = confirm('Apakah Anda yakin ingin keluar dari akun Bisnis Center?')
	if (yakin) {
		fetch('/logout', { method: 'POST', credentials: 'same-origin' }).then(function () {
			localStorage.removeItem('isLoggedIn')
			localStorage.removeItem('wc_user')
			window.location.href = '/'
		}).catch(function () {
			localStorage.removeItem('isLoggedIn')
			localStorage.removeItem('wc_user')
			window.location.href = '/'
		})
	}
}

async function muatUserSidebar() {
	let hasil = null

	try {
		const respon = await fetch('/api/auth/user', { credentials: 'same-origin' })
		if (respon.ok) {
			hasil = await respon.json()
			localStorage.setItem('isLoggedIn', 'true')
			localStorage.setItem('wc_user', JSON.stringify(hasil))
		} else {
			localStorage.removeItem('isLoggedIn')
			localStorage.removeItem('wc_user')
			return
		}
	} catch (e) {
		const simpanan = localStorage.getItem('wc_user')
		if (simpanan) {
			try {
				hasil = JSON.parse(simpanan)
			} catch (err) {}
		}
	}

	if (!hasil) {
		hasil = { nama: 'Pengguna Bisnis Center', email: 'user@bisniscenter.com' }
	}

	const nama = hasil.nama || 'Pengguna Bisnis Center'
	const email = hasil.email || 'user@bisniscenter.com'
	const inisial = nama.charAt(0).toUpperCase()

	if (namaUserSidebar) {
		namaUserSidebar.textContent = nama
	}

	if (emailUserSidebar) {
		emailUserSidebar.textContent = email
	}

	if (wadahAvatarSidebar) {
		while (wadahAvatarSidebar.firstChild) {
			wadahAvatarSidebar.removeChild(wadahAvatarSidebar.firstChild)
		}

		if (hasil.foto) {
			const img = document.createElement('img')
			img.src = hasil.foto
			img.alt = nama
			img.className = 'w-100 h-100 rounded-circle'
			img.style.objectFit = 'cover'
			wadahAvatarSidebar.appendChild(img)
		} else {
			const div = document.createElement('div')
			div.className = 'sidebar-avatar-inisial'
			div.textContent = inisial
			wadahAvatarSidebar.appendChild(div)
		}
	}
}

function perbaruiBadgeSidebar() {
	const badge = document.getElementById('sidebarBadgeKeranjang')
	if (!badge) {
		return
	}

	let total = 0
	const simpanan = localStorage.getItem('keranjang')

	if (simpanan) {
		try {
			const data = JSON.parse(simpanan)
			if (Array.isArray(data)) {
				for (let i = 0; i < data.length; i++) {
					total = total + (data[i].jumlah || 1)
				}
			}
		} catch (e) {
			total = 0
		}
	}

	badge.textContent = total
	if (total > 0) {
		badge.style.display = 'inline-flex'
	} else {
		badge.style.display = 'none'
	}
}

document.addEventListener('DOMContentLoaded', inisialisasiSidebar)
