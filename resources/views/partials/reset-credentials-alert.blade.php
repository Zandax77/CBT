@if(session('reset_credentials'))
    <div class="alert alert-warning mb-4 flex-column align-items-start">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="ios-squircle ios-tile-orange" style="width:28px;height:28px;border-radius:8px;">
                <x-ios-icon name="key" size="15" />
            </span>
            <strong>Kredensial Password Baru! Catat atau salin sebelum menutup halaman ini:</strong>
        </div>
        <div class="table-responsive w-100 mt-1">
            <table class="table table-sm bg-white rounded-3 mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Role / Kelas</th>
                        <th>Username</th>
                        <th>Password Baru</th>
                        <th class="text-end" style="width: 1%;">Salin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(session('reset_credentials') as $cred)
                        <tr>
                            <td class="fw-bold text-dark">{{ $cred['name'] }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ strtoupper($cred['role']) }}</span>
                                @if(!empty($cred['class_name']))
                                    <span class="badge bg-primary">{{ $cred['class_name'] }}</span>
                                @endif
                            </td>
                            <td><code>{{ $cred['username'] }}</code></td>
                            <td><code class="text-danger fw-bold fs-6">{{ $cred['password'] }}</code></td>
                            <td class="text-end">
                                <button type="button" class="btn-action btn-action-primary btn-action-icon"
                                        onclick='copyResetCredential(@json($cred["username"]), @json($cred["password"]), this)'
                                        title="Salin Username &amp; Password">
                                    <x-ios-icon name="copy" size="14" />
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @once
        @push('scripts')
        <script>
        function copyResetCredential(username, password, btn) {
            const text = `Username: ${username}\nPassword: ${password}`;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(() => {
                    btn.classList.remove('btn-action-primary');
                    btn.classList.add('btn-action-success');
                    setTimeout(() => {
                        btn.classList.remove('btn-action-success');
                        btn.classList.add('btn-action-primary');
                    }, 1500);
                });
            }
        }
        </script>
        @endpush
    @endonce
@endif
