
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers | Krupa CRM</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #f5f6fa;
            color: #20263a;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            background: #171c2e;
            color: white;
            position: fixed;
            padding: 30px 20px;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 45px;
        }

        .nav-title {
            color: #8b91a5;
            font-size: 11px;
            margin: 25px 10px 12px;
            text-transform: uppercase;
        }

        .nav-link {
            display: block;
            padding: 13px;
            color: #b8bfd0;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 7px;
        }

        .nav-link.active,
        .nav-link:hover {
            background: #343c59;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar p {
            color: #858b9b;
            margin-top: 7px;
        }

        .profile {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h2 {
            font-size: 25px;
        }

        .btn {
            display: inline-block;
            background: #635bdb;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #5149c2;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,.03);
        }

        .search {
            width: 100%;
            padding: 13px;
            border: 1px solid #e5e7ef;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            color: #858b9b;
            font-size: 12px;
            text-transform: uppercase;
            padding: 15px 12px;
            border-bottom: 1px solid #eee;
        }

        td {
            padding: 18px 12px;
            border-bottom: 1px solid #f0f0f4;
            font-size: 14px;
        }

        .status {
            background: #e5f8ed;
            color: #16834a;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .actions a {
            color: #635bdb;
            text-decoration: none;
            margin-right: 10px;
        }

        .delete-btn {
            background: none;
            border: none;
            color: #e34d59;
            cursor: pointer;
            font-size: 14px;
        }

        .alert {
            background: #e5f8ed;
            color: #16834a;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 800px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .card {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }


/* Premium dashboard statistics */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 24px;
    border-radius: 16px;
    border: 1px solid #eceef5;
    transition: transform .25s ease, box-shadow .25s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(30, 35, 70, .08);
}

.stat-card p {
    color: #737b90;
    font-size: 14px;
    margin: 15px 0 8px;
}

.stat-card h2 {
    font-size: 30px;
    font-weight: 750;
    color: #20263a;
}

.stat-card span {
    display: block;
    color: #9299aa;
    font-size: 12px;
    margin-top: 8px;
}

.stat-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 22px;
}

.purple { background: #eeeaff; color: #635bdb; }
.green { background: #e4f8ed; color: #159957; }
.orange { background: #fff1df; color: #e58a25; }
.blue { background: #e5f1ff; color: #3478d4; }

@media(max-width: 1100px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 500px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .topbar {
        align-items: flex-start;
        gap: 15px;
    }
}

    </style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">✦ Krupa CRM</div>

    <div class="nav-title">Main Menu</div>

    <a href="/customers" class="nav-link active">
        👥 Customers
    </a>

    <a href="#" class="nav-link">🎯 Leads</a>
    <a href="#" class="nav-link">📅 Follow-ups</a>
    <a href="#" class="nav-link">✓ Tasks</a>

    <div class="nav-title">Management</div>

    <a href="#" class="nav-link">📊 Reports</a>
    <a href="#" class="nav-link">⚙ Settings</a>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Customer Management</h1>
            <p>Manage and organize your customer relationships.</p>
        </div>

        <div class="profile">
            Admin Account
        </div>
    </div>

    <div class="header">
        <div>
            <h2>All Customers</h2>
            <p style="color:#858b9b;margin-top:7px;">
                Manage your customer database
            </p>
        </div>

        <a href="{{ route('customers.create') }}" class="btn">
            + Add Customer
        </a>
    </div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon purple">♙</div>
        <p>Total Customers</p>
        <h2>{{ $totalCustomers }}</h2>
        <span>All registered customers</span>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">✓</div>
        <p>Active Customers</p>
        <h2>{{ $activeCustomers }}</h2>
        <span>Currently active</span>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">◷</div>
        <p>Inactive Customers</p>
        <h2>{{ $inactiveCustomers }}</h2>
        <span>Currently inactive</span>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue">▦</div>
        <p>Companies</p>
        <h2>{{ $totalCompanies }}</h2>
        <span>Unique companies</span>
    </div>

</div>


    <div class="card">

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <input
            type="text"
            class="search"
            id="customerSearch"
            placeholder="Search customers..."
        >

        <table id="customerTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Company</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>
                            <strong>{{ $customer->full_name }}</strong>
                        </td>

                        <td>{{ $customer->company ?? '-' }}</td>

                        <td>{{ $customer->email ?? '-' }}</td>

                        <td>{{ $customer->phone ?? '-' }}</td>

                        <td>
                            <span class="status">
                                {{ ucfirst($customer->status) }}
                            </span>
                        </td>

                        <td class="actions">
                            <a href="{{ route('customers.show', $customer) }}">
                                View
                            </a>

                            <a href="{{ route('customers.edit', $customer) }}">
                                Edit
                            </a>

                            <form
                                action="{{ route('customers.destroy', $customer) }}"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Delete this customer?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:35px;">
                            No customers found. Add your first customer!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $customers->links() }}
        </div>

    </div>

</main>

<script>
    document.getElementById('customerSearch').addEventListener('input', function () {
        const search = this.value.toLowerCase();

        document.querySelectorAll('#customerTable tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(search)
                ? ''
                : 'none';
        });
    });
</script>

</body>
</html>
