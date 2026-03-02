
import express from 'express'; import helmet from 'helmet'; import cors from 'cors'; import dotenv from 'dotenv'; import morgan from 'morgan'; dotenv.config();
import { verifyJWT } from './middleware/auth.js';
import { technicianRouter } from './routes/technician.js';
import { authRouter } from './routes/auth.js';

const app = express(); app.use(express.json()); app.use(morgan('combined'));
app.use(helmet());
app.use(cors({ origin: (process.env.CORS_ORIGIN||'*').split(',').map(s=>s.trim()) }));
app.get('/health',(req,res)=>res.json({ ok:true }));
app.use('/auth', authRouter);
app.use('/technician', verifyJWT, technicianRouter);

app.listen(process.env.PORT||8080, ()=> console.log('API up'));
