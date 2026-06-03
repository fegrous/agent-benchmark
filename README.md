# Agent 性能评分系统 (Agent Benchmark)

LLM Agent Runtime Benchmark — 5 维量化评分，Python 自测脚本，stdlib only。

## 快速开始

```bash
python3 bench_agent.py
```

## 评分维度

| 维度 | 权重 | 指标 |
|------|:----:|------|
| 🚀 响应速度 | 30% | P50 单次往返 |
| ✅ 稳定性 | 25% | 成功率 % |
| 📊 压力表现 | 20% | 衰减率 % |
| 💾 资源效率 | 15% | min(CPU分, 内存分) |
| 🔧 工具链 | 10% | min(Python分, 磁盘分) |

总分 0~120 分制，S+ 极致 ≥108 → D 严重 <30。

## 输出模式

```bash
# 完整输出
python3 bench_agent.py

# 精简输出（适合聊天框）
python3 bench_agent.py --brief

# 静默模式（仅写 /tmp/agent_bench_report.json）
python3 bench_agent.py --json
```

## 依赖

- Python 3.6+
- **stdlib only** — 零外部依赖

## 展示页

在线评分展示：https://fegrous.top/benchmark/

## 许可

MIT
