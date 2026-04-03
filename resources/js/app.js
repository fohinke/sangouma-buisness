import './bootstrap';

import * as bootstrap from 'bootstrap/dist/js/bootstrap.bundle.min.js';
import $ from 'jquery';
import DataTable from 'datatables.net-bs5';
import { Chart, registerables } from 'chart.js';

window.bootstrap = bootstrap;
window.$ = $;
window.jQuery = $;
window.DataTable = DataTable;

Chart.register(...registerables);
window.Chart = Chart;
