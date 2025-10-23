<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Referral Landing </title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    :root {
      --pink: #fdeef0;
      --accent: #ff6f3c;
      --deep: #3b1f26;
      --muted: #7a7a7a;
      --card-bg: #ffffff;
      --shadow: 0 8px 30px rgba(15, 15, 15, 0.08);
      --radius: 14px;
      font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
    }

    * {
      box-sizing: border-box
    }

    body {
      margin: 0;
      background: var(--pink);
      color: #111
    }

    /* page grid */
    .hero {
      display: grid;
      grid-template-columns: 1fr 520px;
      align-items: stretch;
      min-height: 640px;
      gap: 0;
      padding: 48px 64px;
    }

    .left {
      padding: 48px 64px 64px 0;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .brand {
      color: var(--accent);
      font-weight: 700;
      font-size: 34px;
      margin: 0;
      letter-spacing: -0.4px;
    }

    h1 {
      font-size: 44px;
      margin: 8px 0 16px 0;
      line-height: 1.02;
      font-weight: 700;
      color: #111;
    }

    p.lead {
      margin: 0 0 18px 0;
      color: var(--muted);
      font-size: 16px;
    }

    a.terms {
      color: #222;
      text-decoration: underline;
      font-size: 14px;
      margin-top: 12px
    }

    .right {
      background: linear-gradient(180deg, #f25b3c 0%, #7a2f2f 100%);
      display: flex;
      flex-direction: column;
      padding: 24px;
      gap: 14px;
    }

    /* use the provided hero image as a collage block */
    .hero-image {
      flex: 1;
      background: url('/mnt/data/makeing.jpg') center/cover no-repeat;
      border-radius: 12px;
      box-shadow: var(--shadow);
      min-height: 240px;
    }

    /* Card for form centered overlapping the bottom of page */
    .card-wrap {
      position: relative;
      grid-column: 1 / -1;
      display: flex;
      justify-content: center;
      margin-top: 24px;
    }

    .card {
      width: 640px;
      background: var(--card-bg);
      border-radius: 14px;
      padding: 28px;
      box-shadow: var(--shadow);
      transform: translateY(-60px);
    }

    .card h3 {
      margin: 0 0 12px 0;
      font-size: 16px;
      font-weight: 600
    }

    .input-row {
      display: flex;
      gap: 12px;
      align-items: center
    }

    .input-row input[type="text"] {
      flex: 1;
      padding: 12px 14px;
      border: 1px solid #eee;
      border-radius: 8px;
      font-size: 14px
    }

    .btn {
      background: #111;
      color: #fff;
      padding: 10px 16px;
      border-radius: 8px;
      border: none;
      cursor: pointer
    }

    .small {
      font-size: 12px;
      color: var(--muted);
      margin-top: 8px
    }

    .divider {
      height: 1px;
      background: #f0f0f0;
      margin: 14px 0;
      border-radius: 2px
    }

    .share-row {
      display: flex;
      align-items: center;
      gap: 10px
    }

    .ref-input {
      flex: 1;
      padding: 10px;
      border: 1px solid #eee;
      border-radius: 8px
    }

    .icon-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 1px solid #eee;
      padding: 8px;
      border-radius: 8px;
      cursor: pointer
    }

    .icon-btn.copied {
      background: #111;
      color: #fff;
      border-color: #111;
    }

    /* responsive */
    @media (max-width:980px) {
      .hero {
        grid-template-columns: 1fr;
        padding: 28px
      }

      .right {
        order: -1
      }

      .card {
        width: 100%;
        transform: translateY(-40px)
      }
    }

    @media (max-width:420px) {
      h1 {
        font-size: 28px
      }

      .brand {
        font-size: 24px
      }

      .card {
        padding: 18px
      }

      .input-row input[type="text"] {
        font-size: 13px
      }
    }

    /* small helpers */
    .muted {
      color: var(--muted)
    }

    /* Modal styles */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 1000;
      padding: 20px;
    }

    .modal.show {
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background: white;
      padding: 24px;
      border-radius: var(--radius);
      max-width: 500px;
      width: 100%;
      max-height: 80vh;
      overflow-y: auto;
      position: relative;
    }

    .modal-title {
      margin: 0 0 16px 0;
      font-size: 18px;
      font-weight: 600;
    }

    .close-modal {
      position: absolute;
      right: 16px;
      top: 16px;
      border: none;
      background: none;
      cursor: pointer;
      padding: 8px;
      font-size: 20px;
      color: var(--muted);
    }

    .email-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .email-list li {
      padding: 8px 12px;
      border-bottom: 1px solid #eee;
      font-size: 14px;
    }

    .email-list li:last-child {
      border-bottom: none;
    }
  </style>
</head>

<body>
  <main class="hero" role="main">
    <section class="left">
      <div>
        <div class="brand">quadtrum,</div>
        <h1>take the credit for<br />referring friends to Fiverr</h1>
        <p class="lead">Earn up to $500 in Fiverr Credits — up to $100 from each referral.</p>
        <a class="terms" href="#">Terms and conditions apply</a>
      </div>
    </section>

    <aside class="right">
      <div class="hero-image" aria-hidden="true"></div>
      <!-- small decorative blocks to evoke the collage on the right of the sample -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div style="height:84px;border-radius:10px;background:rgba(255,255,255,0.06);display:flex;align-items:center;justify-content:center">🎁</div>
        <div style="height:84px;border-radius:10px;background:rgba(255,255,255,0.06);display:flex;align-items:center;justify-content:center">🙌</div>
      </div>
    </aside>

    <!-- form card overlaps grid -->
    <div class="card-wrap">
      <form class="card" onsubmit="event.preventDefault();sendInviteFromForm()">
        <h3>Invite friends through email</h3>
        <div class="input-row">
          <input id="inviteEmails" type="text" placeholder="Add Email addresses" aria-label="Add Email addresses" />
          <button id="sendInviteBtn" class="btn">Send</button>
        </div>
        <div class="small">Separate emails with commas</div>
        <div style="text-align:right;margin-top:8px"><a href="#" class="muted" onclick="showEmailPreview(event)">Preview Email</a></div>

        <div class="divider" aria-hidden="true"></div>

        <h3 style="margin-top:6px">Or share your personal referral link</h3>
        <div style="display:flex;gap:10px;align-items:center;margin-top:10px">
          <input id="refLink" class="ref-input" value="https://www.fiverr.com/pe/2K7P" readonly />
          <button type="button" id="copyRefBtn" class="icon-btn">Copy</button>
          <input type="file" id="csvFile" accept=".csv" style="display:none;" />
          <button type="button" class="icon-btn" id="importCsvBtn">Import Csv</button>
        </div>
      </form>
    </div>
  </main>

  <!-- Email Preview Modal -->
  <div id="emailPreviewModal" class="modal">
    <div class="modal-content">
      <button class="close-modal" onclick="closeEmailPreview()">&times;</button>
      <h3 class="modal-title">Email List Preview</h3>
      <ul class="email-list" id="emailList">
        <!-- Emails will be inserted here -->
      </ul>
    </div>
  </div>

  <script>
  // Email preview functions
  function showEmailPreview(event) {
    event.preventDefault();
    fetch('/preview-emails')
      .then(response => response.json())
      .then(data => {
        const emailList = document.getElementById('emailList');
        emailList.innerHTML = data.emails.length 
          ? data.emails.map(item => `
              <li data-email="${item.email}">
                <span class="email-text">${item.email}</span>
                <span class="email-status" style="float:right;color:green;${item.is_sent ? 'display:inline' : 'display:none'}">✔</span>
              </li>
            `).join('')
          : '<li class="muted">No emails in the list yet</li>';
        document.getElementById('emailPreviewModal').classList.add('show');
      })
      .catch(error => {
        console.error('Error fetching emails:', error);
        alert('Could not load email preview');
      });
  }

  function closeEmailPreview() {
    document.getElementById('emailPreviewModal').classList.remove('show');
  }

  // Close modal when clicking outside
  document.getElementById('emailPreviewModal').addEventListener('click', (e) => {
    if (e.target.id === 'emailPreviewModal') {
      closeEmailPreview();
    }
  });

  document.getElementById('importCsvBtn').addEventListener('click', () => {
    document.getElementById('csvFile').click();
  });

  document.getElementById('csvFile').addEventListener('change', async (e) => {
    const file = e.target.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('file', file);

    try {
      const response = await fetch('/import-csv', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
      });
      const result = await response.json();
      alert(result.message);
    } catch (error) {
      alert('Upload failed.');
    }
  });

  // Send invites entered in the form (single or comma-separated emails)
  async function sendInviteFromForm() {
    const raw = document.getElementById('inviteEmails').value || '';
    const emails = raw.split(',').map(s => s.trim()).filter(Boolean);
    if (!emails.length) return alert('Enter at least one valid email');

    try {
      const resp = await fetch('/send-emails', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ emails })
      });
      const result = await resp.json();

      // Update preview list UI: mark only the emails that were sent in the response
      emails.forEach(email => {
        const li = document.querySelector(`#emailList li[data-email="${CSS.escape(email)}"]`);
        if (li) {
          const statusEl = li.querySelector('.email-status');
          if (result.results && result.results[email] === 'sent') {
            statusEl.style.display = 'inline';
          }
        }
      });

      alert('Invites sent');
    } catch (err) {
      console.error('Invite send failed', err);
      alert('Invite send failed');
    }
  }

  // Copy referral link handler with feedback
  (() => {
    const copyBtn = document.getElementById('copyRefBtn');
    const refInput = document.getElementById('refLink');

    if (!copyBtn || !refInput) return;

    const showCopied = (btn) => {
      const original = btn.textContent;
      btn.textContent = 'Copied!';
      btn.classList.add('copied');
      setTimeout(() => {
        btn.textContent = original;
        btn.classList.remove('copied');
      }, 1800);
    };

    copyBtn.addEventListener('click', async () => {
      const text = refInput.value || refInput.getAttribute('value') || '';
      if (!text) return;

      // Try Clipboard API first
      if (navigator.clipboard && navigator.clipboard.writeText) {
        try {
          await navigator.clipboard.writeText(text);
          showCopied(copyBtn);
          return;
        } catch (e) {
          // fall through to execCommand fallback
        }
      }

      // Fallback: create a temporary textarea, select and copy
      const ta = document.createElement('textarea');
      ta.value = text;
      // prevent scrolling to bottom
      ta.style.position = 'fixed';
      ta.style.left = '-9999px';
      document.body.appendChild(ta);
      ta.focus();
      ta.select();
      try {
        const ok = document.execCommand('copy');
        if (ok) showCopied(copyBtn);
      } catch (err) {
        console.warn('Copy fallback failed', err);
      }
      document.body.removeChild(ta);
    });
  })();
</script>

</body>
</html>