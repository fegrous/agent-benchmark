# Agent 性能评分系统 (Agent Benchmark)

## 为什么需要这个？

当前的 LLM Agent（Claude Code、Codex CLI、Hermes Agent、Cursor 等）缺乏一套**统一的、可复现的运行时性能基准**。用户只知道"这个 Agent 好用/不好用"，但无法量化：

- **这个 Agent 到底有多快？** P50 往返延迟多少秒？
- **连续对话会不会越用越慢？** 衰减率多少？
- **稳定性够吗？** 10 次请求成功率 100%？还是经常超时？
- **资源占用多少？** CPU 吃满了吗？内存还剩多少？
- **跟另一个 Agent 比谁更好？** 没有客观数据支撑。

这套工具就是解决这个问题的——**一个 stdlib-only 的 Python 脚本，任何服务器都能跑，跑完出一份 5 维评分卡**。

## 适用场景

- 🖥️ **Serverless / 低配服务器**（如 2 核 2G 的 Alibaba Cloud ECS）——测测你的 Agent 能不能跑、有多慢
- 🏗️ **CI/CD 流水线**——每次部署后自动跑一遍，监控性能退化
- 🔁 **模型切换对比**——换模型/换 provider 前后各跑一次，用数据说话
- 🧪 **Agent 框架开发**——改一行代码对性能的影响，不是靠感觉
- 📊 **多节点集群**——在所有节点上跑一遍，找出短板

## 当前环境

这是我的服务器实测环境（Alibaba Cloud ECS，2026-06）：

| 项目 | 值 |
|------|-----|
| CPU | Intel Xeon Platinum, 2 核 |
| 内存 | 1.8 GB (可用 ~874 MB) |
| 磁盘 | 40GB SSD (使用 28%) |
| Agent | Hermes Agent + DeepSeek-chat |
| 网络 | 中国大陆 Alibaba Cloud |

**实测评分：71.0 / 120 — B ⚠️（及格偏上）**

## 快速开始

```bash
# 从 GitHub 下载（推荐，版本最新）
curl -O https://raw.githubusercontent.com/fegrous/agent-benchmark/main/bench_agent.py

# 从国内源下载（中国大陆速度快）
curl -O https://fegrous.top/benchmark/bench_agent.py

# 运行（完整输出）
python3 bench_agent.py
```

**不需要装任何依赖。** Python 3.6+ 就够。

或者直接从 GitHub 克隆整个项目：

```bash
git clone https://github.com/fegrous/agent-benchmark.git
cd agent-benchmark
python3 bench_agent.py
```

## 五维评分体系

| 维度 | 权重 | 指标 | 计分方式 |
|------|:----:|------|:--------:|
| 🚀 响应速度 | 30% | P50 单次往返 | 指数衰减，越快越高 |
| ✅ 稳定性 | 25% | 成功率 % | 线性，99% = 99分 |
| 📊 压力表现 | 20% | 衰减率 % | sigmoid，负衰减加分 |
| 💾 资源效率 | 15% | min(CPU分, 内存分) | 双指标取低 |
| 🔧 工具链 | 10% | min(Python分, 磁盘分) | 双指标取低 |

**总分 0~120**，满分几乎不可能——这才是合理的评分，因为真实服务器永远有瓶颈。

### 评级标准

| 总分 | 评级 | 含义 |
|:----:|:----:|:----:|
| 108~120 | S+ 🥇 | 极致 |
| 90~107 | S 🏆 | 顶配 |
| 75~89 | A ✅ | 优良 |
| 60~74 | B ⚠️ | 及格 |
| 30~59 | C 🔻 | 需优化 |
| < 30 | D ❌ | 严重 |

## 输出模式

```bash
# 完整输出（含各维度明细）
python3 bench_agent.py

# 精简输出（2行，适合聊天框）
python3 bench_agent.py --brief

# 静默模式（仅写 /tmp/agent_bench_report.json）
python3 bench_agent.py --json
```

`--json` 模式输出的 JSON 文件可以被其他 Agent 直接读取：

```python
import json
report = json.load(open('/tmp/agent_bench_report.json'))
print(f"总分: {report['total_score']} ({report['total_grade']})")
```

## 展示页

在线评分展示 + 脚本下载：**https://fegrous.top/benchmark/**

## 类似项目

本项目聚焦于 **Agent 运行时性能**（延迟 / 稳定性 / 资源），与这些评估方向互补：

- [lm-evaluation-harness](https://github.com/EleutherAI/lm-evaluation-harness) — LLM 模型本身的知识 / 推理能力评测
- [AgentBench](https://github.com/THUDM/AgentBench) — Agent 任务完成能力（游戏 / OS / 浏览器）
- [SWE-bench](https://www.swebench.com/) — Agent 的软件工程能力

## 许可

MIT
