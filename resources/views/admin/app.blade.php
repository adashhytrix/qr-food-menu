<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GetStats | Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
</head>
<body>

@include('admin.layout.aside')

 <main class="main">
@include('admin.layout.header')
  @yield('content')
 </main>



    
  <div class="modal fade" id="recordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <form id="recordForm">
        <div class="modal-header"><h5 class="modal-title" id="modalTitle">Add Data</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
          <input type="hidden" id="recordId">
          <div class="mb-3"><label class="form-label" for="recordName">Name</label><input class="form-control" id="recordName" required maxlength="50" placeholder="Enter name"></div>
          <div class="mb-3"><label class="form-label" for="recordCompany">Company</label><input class="form-control" id="recordCompany" required maxlength="70" placeholder="Enter company"></div>
          <div class="mb-3"><label class="form-label" for="recordSales">Sales</label><input class="form-control" id="recordSales" required maxlength="30" placeholder="e.g. Sale 0238"></div>
          <div class="mb-3"><label class="form-label" for="recordDate">Date</label><input class="form-control" id="recordDate" type="datetime-local" required></div>
          <div><label class="form-label" for="recordStatus">Status</label><select class="form-select" id="recordStatus"><option>Paid</option><option>Rejected</option><option>Pending</option></select></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" style="background:var(--purple);border-color:var(--purple)" type="submit">Save Record</button></div>
      </form>
    </div></div>
  </div>

  <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Record Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body" id="viewDetails"></div>
  </div></div></div>

  <div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast" id="appToast" role="alert"><div class="toast-header"><strong class="me-auto">GetStats</strong><small>Just now</small><button type="button" class="btn-close" data-bs-dismiss="toast"></button></div><div class="toast-body" id="toastMessage">Done.</div></div></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const seed = [
      ["Martin","Total France","Sale 0238","2018-10-27T16:43","Paid"],
      ["Martin","Total France","Sale 0238","2018-10-27T16:43","Paid"],
      ["Martin","Total France","Sale 0238","2018-10-27T16:43","Rejected"],
      ["Martin","Total France","Sale 0238","2018-10-27T16:43","Pending"],
      ["Martin","Total France","Sale 0238","2018-10-27T16:43","Paid"],
      ["Martin","Total France","Sale 0238","2018-10-27T16:43","Rejected"],
      ["Martin","Total France","Sale 0238","2018-10-27T16:43","Pending"],
      ["Martin","Total France","Sale 0238","2018-10-27T16:43","Paid"],
      ["Martin","Total France","Sale 0238","2018-10-27T16:43","Paid"],
      ["Sophia","North Star","Sale 0241","2018-10-29T10:20","Pending"],
      ["David","Blue Ocean","Sale 0244","2018-10-30T12:15","Paid"],
      ["Emma","Green Field","Sale 0247","2018-10-31T09:30","Rejected"]
    ];
    let records = seed.map((r,i)=>({id:i+1,name:r[0],company:r[1],sales:r[2],date:r[3],status:r[4]}));
    let currentPage=1, nextId=records.length+1;
    const body=document.getElementById('recordsBody'), search=document.getElementById('searchInput'), pageSize=document.getElementById('pageSize'), pagination=document.getElementById('pagination');
    const recordModal=new bootstrap.Modal(document.getElementById('recordModal'));
    const viewModal=new bootstrap.Modal(document.getElementById('viewModal'));
    const toast=new bootstrap.Toast(document.getElementById('appToast'),{delay:2400});
    const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    function showToast(message){document.getElementById('toastMessage').textContent=message;toast.show()}
    function formatDate(value){const d=new Date(value);return Number.isNaN(d.getTime())?value:d.toLocaleDateString('en-GB')+' - '+d.toLocaleTimeString('en-GB',{hour:'2-digit',minute:'2-digit',hour12:false})}
    function filtered(){const q=search.value.trim().toLowerCase();return records.filter(r=>[r.id,r.name,r.company,r.sales,r.date,r.status].join(' ').toLowerCase().includes(q))}
    function render(){
      const list=filtered(), size=Number(pageSize.value), pages=Math.max(1,Math.ceil(list.length/size));
      currentPage=Math.min(currentPage,pages);const start=(currentPage-1)*size, rows=list.slice(start,start+size);
      body.innerHTML=rows.map((r,i)=>`<tr><td>${String(start+i+1).padStart(3,'0')}</td><td>${esc(r.name)}</td><td>${esc(r.company)}</td><td>${esc(r.sales)}</td><td>${esc(formatDate(r.date))}</td><td><span class="status ${r.status.toLowerCase()}">${esc(r.status)}</span></td><td class="text-center"><button class="action-btn" title="View" data-action="view" data-id="${r.id}"><i class="bi bi-eye"></i></button><button class="action-btn" title="Edit" data-action="edit" data-id="${r.id}"><i class="bi bi-pencil-square"></i></button><button class="action-btn" title="Delete" data-action="delete" data-id="${r.id}"><i class="bi bi-trash3"></i></button></td></tr>`).join('');
      document.getElementById('emptyState').classList.toggle('d-none',rows.length!==0);
      pagination.innerHTML='';
      const add=(label,page,disabled=false,active=false)=>{const li=document.createElement('li');li.innerHTML=`<button type="button" class="${active?'active':''}" ${disabled?'disabled':''}>${label}</button>`;li.querySelector('button').addEventListener('click',()=>{currentPage=page;render()});pagination.appendChild(li)};
      add('<i class="bi bi-chevron-left"></i>',Math.max(1,currentPage-1),currentPage===1);
      for(let p=1;p<=pages;p++){if(p<=4||p===pages||Math.abs(p-currentPage)<=1){add(p,p,false,p===currentPage)}else if(p===5&&pages>6){const li=document.createElement('li');li.innerHTML='<span class="px-2">...</span>';pagination.appendChild(li);}}
      add('<i class="bi bi-chevron-right"></i>',Math.min(pages,currentPage+1),currentPage===pages);
    }
    function resetForm(){document.getElementById('recordForm').reset();document.getElementById('recordId').value='';document.getElementById('modalTitle').textContent='Add Data'}
    document.getElementById('addBtn').addEventListener('click',resetForm);
    document.getElementById('recordForm').addEventListener('submit',e=>{
      e.preventDefault();const id=Number(document.getElementById('recordId').value);
      const data={name:document.getElementById('recordName').value.trim(),company:document.getElementById('recordCompany').value.trim(),sales:document.getElementById('recordSales').value.trim(),date:document.getElementById('recordDate').value,status:document.getElementById('recordStatus').value};
      if(!data.name||!data.company||!data.sales||!data.date)return;
      if(id){records=records.map(r=>r.id===id?{...r,...data}:r);showToast('Record updated successfully.')}
      else{records.unshift({id:nextId++,...data});showToast('New record added successfully.');currentPage=1}
      recordModal.hide();render();
    });
    body.addEventListener('click',e=>{
      const btn=e.target.closest('button[data-action]');if(!btn)return;
      const id=Number(btn.dataset.id),r=records.find(x=>x.id===id);if(!r)return;
      if(btn.dataset.action==='view'){
        document.getElementById('viewDetails').innerHTML=`<dl class="row mb-0">${[['ID',r.id],['Name',r.name],['Company',r.company],['Sales',r.sales],['Date',formatDate(r.date)],['Status',r.status]].map(([k,v])=>`<dt class="col-4 text-secondary">${k}</dt><dd class="col-8">${esc(v)}</dd>`).join('')}</dl>`;viewModal.show();
      }else if(btn.dataset.action==='edit'){
        document.getElementById('recordId').value=r.id;document.getElementById('recordName').value=r.name;document.getElementById('recordCompany').value=r.company;document.getElementById('recordSales').value=r.sales;document.getElementById('recordDate').value=r.date;document.getElementById('recordStatus').value=r.status;document.getElementById('modalTitle').textContent='Edit Data';recordModal.show();
      }else if(btn.dataset.action==='delete'&&confirm(`Delete record for ${r.name}?`)){records=records.filter(x=>x.id!==id);render();showToast('Record deleted.')}
    });
    search.addEventListener('input',()=>{currentPage=1;render()});pageSize.addEventListener('change',()=>{currentPage=1;render()});
    document.getElementById('notificationBtn').addEventListener('click',()=>showToast('You are all caught up!'));
    document.getElementById('logoutLink').addEventListener('click',e=>{e.preventDefault();if(confirm('Are you sure you want to logout?'))showToast('Demo logout clicked.')});
    document.querySelectorAll('.side-link[data-page]').forEach(link=>link.addEventListener('click',e=>{e.preventDefault();document.querySelectorAll('.side-link').forEach(x=>x.classList.remove('active'));link.classList.add('active');document.getElementById('pageTitle').textContent='My '+link.dataset.page;closeSidebar();if(link.dataset.page!=='Dashboard')showToast(link.dataset.page+' section is a demo navigation item.');}));
    const sidebar=document.getElementById('sidebar'),overlay=document.getElementById('overlay');
    function closeSidebar(){sidebar.classList.remove('show');overlay.classList.remove('show')}
    document.getElementById('menuToggle').addEventListener('click',()=>{sidebar.classList.toggle('show');overlay.classList.toggle('show')});overlay.addEventListener('click',closeSidebar);
    render();
  </script>
</body>
</html>


