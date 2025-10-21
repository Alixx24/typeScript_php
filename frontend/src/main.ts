import { renderLoginForm, renderRegisterForm } from './auth';
import { initRouter } from './router.js';

const app = document.getElementById('app') as HTMLElement;

initRouter(app);
