
require('dotenv').config();
const express = require('express');
const helmet = require('helmet');
const cors = require('cors');
const rateLimit = require('express-rate-limit');
const morgan = require('morgan');

const { ensureSchema } = require('./ensureSchema');
const usersRouter = require('./routes/users');
const notFound = require('./middleware/notFound');
const errorHandler = require('./middleware/error');

const app = express();

app.use(helmet());
app.use(cors({ origin: '*', methods: ['GET', 'POST', 'DELETE'] }));
app.use(morgan('combined'));
app.use(express.json());
app.use(rateLimit({ windowMs: 15 * 60 * 1000, max: 100 }));

app.get('/health', (_req, res) => res.json({ status: 'ok' }));

app.use('/users', usersRouter);

app.use(notFound);
app.use(errorHandler);

const PORT = process.env.PORT || 3000;

ensureSchema()
  .then(() => app.listen(PORT, () => console.log(`API läuft auf http://localhost:${PORT}`)))
  .catch((err) => {
    console.error('Schema-Init fehlgeschlagen:', err);
    process.exit(1);
  });
