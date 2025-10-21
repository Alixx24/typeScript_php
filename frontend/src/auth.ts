// auth.ts

export function renderLoginForm(container: HTMLElement) {
  container.innerHTML = `
    <h2>Login</h2>
    <form>
      <input type="email" placeholder="Email" /><br />
      <input type="password" placeholder="Password" /><br />
      <button>Login</button>
    </form>
    <a href="#register">Don't have an account? Register</a>
  `;
}

export function renderRegisterForm(container: HTMLElement) {
  container.innerHTML = `
    <h2>Register</h2>
    <form>
      <input type="text" placeholder="Name" /><br />
      <input type="email" placeholder="Email" /><br />
      <input type="password" placeholder="Password" /><br />
      <button>Register</button>
    </form>
    <a href="#login">Already have an account? Login</a>
  `;
}

export function renderDashboard(container: HTMLElement) {
  container.innerHTML = `
    <h2>Welcome to Dashboard</h2>
    <p>You are now logged in.</p>
  `;
}
